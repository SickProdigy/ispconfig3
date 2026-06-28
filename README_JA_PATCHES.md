# ??? Report: Japanese Localization & Source Adjustments

This document records the manual adjustments and naming conventions established for the Japanese localization of ISPConfig 3.3.1p1.

## ?? Summary of Findings: Hardcoded Strings
    - **Identified Hardcoded Locations**: 91 points (Note: This list is **NOT exhaustive** and represents only the most prominent UI elements).
    - **File Types**: `*.php`, `*.htm`, `*.html`
    - **Status**: These strings were found outside of the standard `.lng` system. We have provided localized equivalents in our environment to ensure a seamless user experience.

## ???? Important Note: Naming Convention (jp vs. ja)
    We have intentionally maintained the language file naming as **`jp.lng`** instead of the ISO-standard `ja.lng`.

    ### Reason: Flag Discrepancy in ISPConfig UI
    - **The "ja" Issue**: Currently, selecting the language code `ja` (Japanese) in the ISPConfig interface displays the **Jamaican flag**, as the system maps the language code directly to the flag icon filename (`ja.png`).
    - **The "jp" Solution**: By using `jp.lng`, the system correctly displays the **Japanese flag** (Hinomaru), matching the country code `jp.png`.
    - **Recommendation**: For a permanent fix, we suggest updating the ISPConfig UI logic to map the `ja` language code to the `jp.png` icon, allowing the use of standard `ja.lng` files without visual inconsistency.

## ?? Major Patched Locations
    - **Module Navigation (`lib/module.conf.php`)**: Titles for 'Email Routing', 'Postfix Whitelist', etc., were hardcoded in English.
    - **Error Templates (`server/conf/error/jp/*.html`)**: Fully localized error responses.

---
*Prepared by Yasunori Matsuki and Nabi (Technical Assistant)*
