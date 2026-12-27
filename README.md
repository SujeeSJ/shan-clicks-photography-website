# shan-clicks-photography-website

WordPress website for Shan Clicks Photography, Trincomalee.

- `shan-clicks-theme/`: the design
- `shan-clicks-core/`: plugin with galleries, services, prices, booking form, search descriptions, security and first-time setup
- New installs start hidden (Coming soon page). Open the site in Shan Clicks > Open or hide the website
- `docs/owner-guide.html`: how to run the site and put it online
- `Quotation-template.docx`: quotation with blank amounts
- `tools/build.sh`: makes the two ZIP files to upload to WordPress
- `tools/tests/`: browser tests (Playwright) for a local test site at `127.0.0.1:8099`. `SC_TMP` is the folder for screenshots and captured mail

## Client photographs

The 48 starting photographs belong in `shan-clicks-core/seed/`. They are not in this repository. Put them there before running `tools/build.sh`, because the first-time setup needs them.
