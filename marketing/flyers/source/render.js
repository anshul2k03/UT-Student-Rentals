const { chromium } = require('playwright');
const path = require('path');
(async () => {
  const browser = await chromium.launch();
  for (const t of ['light','dark']) {
    const page = await browser.newPage();
    await page.goto('file://' + path.resolve(__dirname, `flyer-${t}.html`), { waitUntil: 'load' });
    await page.evaluate(() => document.fonts.ready);
    await page.pdf({ path: path.resolve(__dirname, `flyer-${t}.pdf`), width: '8.5in', height: '11in', printBackground: true, margin: {top:0,right:0,bottom:0,left:0}, preferCSSPageSize: true });
    await page.close();
  }
  await browser.close();
})();
