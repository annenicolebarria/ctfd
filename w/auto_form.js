import { chromium } from "playwright";

async function autoFill(formUrl) {
    const browser = await chromium.launch({ headless: false, slowMo: 80 });
    const page = await browser.newPage();

    console.log("Opening form...");
    await page.goto(formUrl, { waitUntil: "networkidle" });
    await page.waitForTimeout(2000);

    // === Age ===
    const ageLabels = await page.locator("//div[@role='radio']//span[contains(., '19') and contains(., '24')]");
    if (await ageLabels.count()) {
        await ageLabels.first().click({ force: true });
        console.log("✅ Selected age: 19–24 years old");
    } else console.log("⚠️ Age not found");

    // === Sex ===
    const randomSex = Math.random() > 0.5 ? "Male" : "Female";
    const sexLabels = await page.locator(`//div[@role='radio']//span[contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), '${randomSex.toLowerCase()}')]`);
    if (await sexLabels.count()) {
        await sexLabels.first().click({ force: true });
        console.log(`✅ Selected sex: ${randomSex}`);
    } else console.log("⚠️ Sex not found");

    // === Type of respondent ===
    const typeLabels = await page.locator("//div[@role='radio']//span[contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'pet owner')]");
    if (await typeLabels.count()) {
        await typeLabels.first().click({ force: true });
        console.log("✅ Selected type: Pet Owner");
    } else console.log("⚠️ Pet Owner not found");

    // === Click Next / Susunod ===
    const nextButton = page.locator("//div[@role='button']//span[contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'next') or contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'susunod')]");
    if (await nextButton.count()) {
        await nextButton.first().click({ force: true });
        console.log("➡️ Clicked Next");
    } else console.log("⚠️ Next not found");

    await page.waitForTimeout(2500);

    // === Strongly Agree (for questions A–H, etc.) ===
    const strongAgreeOptions = page.locator("//div[@role='radio']//span[contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'strongly agree')]");
    const total = await strongAgreeOptions.count();
    console.log(`Found ${total} "Strongly Agree" options`);
    for (let i = 0; i < total; i++) {
        await strongAgreeOptions.nth(i).click({ force: true });
        await page.waitForTimeout(100);
    }

    // === Submit ===
    const submitButton = page.locator("//div[@role='button']//span[contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'submit') or contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'isumite')]");
    if (await submitButton.count()) {
        await submitButton.first().click({ force: true });
        console.log("✅ Form submitted successfully!");
    } else console.log("⚠️ Submit not found");

    await page.waitForTimeout(3000);
    await browser.close();
}

const formUrl = process.argv[2];
if (!formUrl) {
    console.error("Usage: node auto_form.js <form_url>");
    process.exit(1);
}

autoFill(formUrl);
