# HÜFNYI™ – Legacy Public Archive

This repository is a sanitized public archive of a legacy, custom-developed PHP/MySQL system.

**HÜFNYI™** stood for an online homeless client registry and institution-management system. It was built as a practical internal tool for social-service workflows, including client records, service usage logs, case notes, reporting, PDF/Excel exports, stock/adonation records, crisis/field-work modules, and map-based views.

## Important status

This is **historical legacy source code**, not a production-ready application.

The codebase reflects the PHP/MySQL style of its era:

- procedural PHP,
- old `mysql_*` functions,
- `session_register`, short PHP tags and ISO-8859-2-era assumptions,
- direct SQL construction in many places,
- legacy vendor libraries and admin-template assets.

Do **not** deploy this publicly as-is. Treat it as a portfolio / archive project only.

## What was removed from this public package

The original private package was cleaned before publication. The public archive intentionally excludes:

- real uploaded client files,
- real client photos,
- generated exports and reports,
- database dumps/backups,
- temporary/trash folders,
- unrelated game/demo content,
- duplicate old library copies,
- local database credentials,
- Google Maps API keys,
- old personal/contact targets,
- binary font files and third-party demos/tests/docs where not needed for understanding the system.

Runtime upload folders are kept only as empty `.gitkeep` placeholders.

## Original technology stack

- PHP
- MySQL
- FPDF
- PHPExcel
- JpGraph
- jQuery / Bootstrap-era admin assets
- Google Maps integration

## Repository purpose

This repository exists to show the architecture, scope, business-domain thinking, and historical development work behind the system. It is not maintained and should not be used with real personal data.

## Suggested modernization direction

A modern rewrite should not patch this code directly. A clean rebuild would be safer using a current framework such as Laravel, with:

- migrations,
- prepared queries / ORM,
- `password_hash()` / `password_verify()`,
- role-based authorization,
- audit logging,
- GDPR-aware data handling,
- file storage isolation,
- tests,
- modern PDF/export handling.

## License

No open-source license is included by default. All rights remain with the original author unless a license is added later.
