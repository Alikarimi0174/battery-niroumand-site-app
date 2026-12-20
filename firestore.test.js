const {
  initializeTestEnvironment,
  assertFails,
  assertSucceeds,
} = require("@firebase/rules-unit-testing");
const { test, before, after, beforeEach } = require("node:test");
const fs = require("node:fs");

let testEnv;
const PROJECT_ID = process.env.GCP_PROJECT || "demo-no-project";
const ALICE_UID = "alice_user_001";
const BOB_UID = "bob_user_002";

const [emulatorHost, emulatorPortStr] = (
  process.env.FIRESTORE_EMULATOR_HOST || "127.0.0.1:8085"
).split(":");
const emulatorPort = parseInt(emulatorPortStr, 10);

before(async () => {
  const rules = fs.readFileSync("./firestore.rules", "utf8");
  testEnv = await initializeTestEnvironment({
    projectId: PROJECT_ID,
    firestore: {
      rules,
      host: emulatorHost,
      port: emulatorPort,
    },
  });
});

after(async () => {
  if (testEnv) {
    await testEnv.cleanup();
  }
});

beforeEach(async () => {
  if (testEnv) {
    await testEnv.clearFirestore();
  }
});

test("Unauthenticated user cannot read or write any user collection", async () => {
  const unauthDb = testEnv.unauthenticatedContext().firestore();
  const past = new Date(Date.now() - 2000);

  await assertFails(unauthDb.collection("users").doc(ALICE_UID).get());
  await assertFails(
    unauthDb.collection("users").doc(ALICE_UID).collection("cartItems").get()
  );
  await assertFails(
    unauthDb.collection("users").doc(ALICE_UID).set({
      userId: ALICE_UID,
      displayName: "Unauthorized",
      loyaltyPoints: 0,
      walletBalance: 0,
      onlineOrdersEnabled: true,
      selectedBranch: "تهران",
      createdAt: past,
      updatedAt: past,
    })
  );
});

test("User profile create, partial update, and cross-user isolation", async () => {
  const aliceDb = testEnv.authenticatedContext(ALICE_UID).firestore();
  const bobDb = testEnv.authenticatedContext(BOB_UID).firestore();
  const past = new Date(Date.now() - 5000);

  await assertSucceeds(
    aliceDb.collection("users").doc(ALICE_UID).set({
      userId: ALICE_UID,
      displayName: "علی کریمی",
      email: "ali@example.com",
      loyaltyPoints: 1200,
      walletBalance: 5000000,
      onlineOrdersEnabled: true,
      selectedBranch: "شعبه مرکزی گنبد کاووس",
      createdAt: past,
      updatedAt: past,
    })
  );

  // Partial update of onlineOrdersEnabled
  await assertSucceeds(
    aliceDb.collection("users").doc(ALICE_UID).update({
      onlineOrdersEnabled: false,
      updatedAt: new Date(Date.now() - 1000),
    })
  );

  // Register valid mobileNumber and nationalId
  await assertSucceeds(
    aliceDb.collection("users").doc(ALICE_UID).update({
      displayName: "علی کریمی",
      mobileNumber: "09123456789",
      nationalId: "0012345679",
      registrationCompleted: true,
      updatedAt: new Date(Date.now() - 800),
    })
  );

  // Reject malformed mobileNumber or nationalId
  await assertFails(
    aliceDb.collection("users").doc(ALICE_UID).update({
      mobileNumber: "12345",
      nationalId: "123",
      registrationCompleted: true,
      updatedAt: new Date(Date.now() - 600),
    })
  );

  // Reject ghost field
  await assertFails(
    aliceDb.collection("users").doc(ALICE_UID).update({
      isAdmin: true,
      updatedAt: new Date(Date.now() - 500),
    })
  );

  // Reject Bob reading or modifying Alice's profile
  await assertFails(bobDb.collection("users").doc(ALICE_UID).get());
  await assertFails(
    bobDb.collection("users").doc(ALICE_UID).update({
      onlineOrdersEnabled: true,
      updatedAt: new Date(Date.now() - 500),
    })
  );
});

test("CartItem and FavoriteItem Kotlin-mirrored CRUD & @DocumentId rejection", async () => {
  const aliceDb = testEnv.authenticatedContext(ALICE_UID).firestore();
  const bobDb = testEnv.authenticatedContext(BOB_UID).firestore();
  const past = new Date(Date.now() - 4000);

  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("cartItems")
      .doc("bat_orb_45")
      .set({
        productId: "bat_orb_45",
        productName: "باتری ۴۵ سیلد B24 چشمی‌دار اوربیتال مخالف",
        brand: "اوربیتال",
        capacityAh: 45,
        qty: 2,
        unitPrice: 75755519,
        discountPercent: 8,
        createdAt: past,
        updatedAt: past,
      })
  );

  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("cartItems")
      .doc("bat_orb_45")
      .update({
        qty: 3,
        updatedAt: new Date(Date.now() - 1000),
      })
  );

  // Reject redundant @DocumentId `id` field
  await assertFails(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("cartItems")
      .doc("bat_atm_50")
      .set({
        id: "bat_atm_50",
        productId: "bat_atm_50",
        productName: "باتری ۵۰ سیلد L1 اتمیک",
        brand: "اتمیک",
        capacityAh: 50,
        qty: 1,
        unitPrice: 57248361,
        discountPercent: 5,
        createdAt: past,
        updatedAt: past,
      })
  );

  // Favorites create + list + cross-user denial
  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("favorites")
      .doc("bat_orb_45")
      .set({
        productId: "bat_orb_45",
        createdAt: past,
      })
  );
  await assertSucceeds(
    aliceDb.collection("users").doc(ALICE_UID).collection("favorites").get()
  );
  await assertFails(
    bobDb.collection("users").doc(ALICE_UID).collection("favorites").get()
  );
});

test("Orders lifecycle, terminal state locking, and future timestamp rejection", async () => {
  const aliceDb = testEnv.authenticatedContext(ALICE_UID).firestore();
  const past = new Date(Date.now() - 5000);

  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("orders")
      .doc("ord_1001")
      .set({
        orderNumber: "NB-1405-1001",
        totalAmount: 72000000,
        discountAmount: 3755519,
        discountCode: "NIROO15",
        status: "SUBMITTED",
        paymentMethod: "ONLINE_GATEWAY",
        deliveryMethod: "EXPRESS_INSTALL",
        addressSummary: "گنبد کاووس، خیابان امام خمینی",
        itemsCount: 1,
        itemsSummary: "باتری ۴۵ آمپر اوربیتال × ۱",
        jalaliDate: "۱۴۰۵/۰۹/۲۴",
        createdAt: past,
        updatedAt: past,
      })
  );

  // Reject future timestamp tampering
  await assertFails(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("orders")
      .doc("ord_future")
      .set({
        orderNumber: "NB-1405-9999",
        totalAmount: 1000,
        discountAmount: 0,
        status: "SUBMITTED",
        paymentMethod: "ONLINE_GATEWAY",
        deliveryMethod: "COURIER",
        addressSummary: "تهران",
        itemsCount: 1,
        itemsSummary: "باتری",
        jalaliDate: "۱۴۰۵/۰۹/۲۴",
        createdAt: new Date(Date.now() + 60000),
        updatedAt: new Date(Date.now() + 60000),
      })
  );

  // Transition to DELIVERED
  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("orders")
      .doc("ord_1001")
      .update({
        status: "DELIVERED",
        updatedAt: new Date(Date.now() - 1000),
      })
  );

  // Terminal state locking: once DELIVERED, further updates fail
  await assertFails(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("orders")
      .doc("ord_1001")
      .update({
        status: "CANCELLED",
        updatedAt: new Date(Date.now() - 500),
      })
  );
});

test("Inventory, Campaigns, WarrantyClaims, Addresses, and Reviews rules", async () => {
  const aliceDb = testEnv.authenticatedContext(ALICE_UID).firestore();
  const past = new Date(Date.now() - 5000);

  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("inventory")
      .doc("bat_orb_45")
      .set({
        productId: "bat_orb_45",
        productName: "باتری ۴۵ اوربیتال",
        warehouse: "انبار مرکزی",
        quantity: 14,
        reorderLevel: 5,
        createdAt: past,
        updatedAt: past,
      })
  );

  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("campaigns")
      .doc("camp_1")
      .set({
        title: "جشنواره باتری EFB",
        type: "BANNER",
        discountCode: "EFB20",
        discountPercent: 20,
        budget: 50000000,
        impressions: 1200,
        clicks: 240,
        conversions: 48,
        active: true,
        createdAt: past,
        updatedAt: past,
      })
  );

  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("warrantyClaims")
      .doc("claim_1")
      .set({
        serialNumber: "SN-99887766",
        claimType: "WARRANTY_CHECK",
        productName: "باتری ۶۶ آمپر EFB سپاهان",
        notes: "استعلام گارانتی ۱۸ ماهه",
        status: "PENDING",
        createdAt: past,
        updatedAt: past,
      })
  );

  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("addresses")
      .doc("addr_1")
      .set({
        title: "فروشگاه مرکزی",
        city: "گنبد کاووس",
        fullAddress: "خیابان امام خمینی جنوبی، پلاک ۴۲",
        phone: "09111234567",
        defaultAddress: true,
        createdAt: past,
        updatedAt: past,
      })
  );

  await assertSucceeds(
    aliceDb
      .collection("users")
      .doc(ALICE_UID)
      .collection("reviews")
      .doc("rev_1")
      .set({
        productId: "bat_orb_45",
        authorName: "رضا محمدی",
        rating: 5,
        comment: "استارت بسیار قوی در سرمای زمستان",
        createdAt: past,
      })
  );
});
