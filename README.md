# HÜFNYI™ – Legacy Social-Service Case Management System

**HÜFNYI™** was a custom-built PHP/MySQL system created for homeless-care and social-service administration.  
The repository is published as a **sanitized historical archive** to document the scope, architecture, and domain logic of a long-running, self-developed internal application.

This code is not a modern production system. It is a preserved legacy project that shows how a real institutional workflow was digitized before today’s framework-heavy web stacks became standard.

## What the system was built for

HÜFNYI was designed to support the daily work of a social-service organization working with homeless and vulnerable clients. The application combined client registry, service usage tracking, case-management notes, reporting, stock/adonation records, map-based field work, and administrative statistics in one internal platform.

Its main goal was practical: replace paper-based and fragmented workflows with a centralized online system where staff could record client interactions, service attendance, case events, documents, field-work observations, and reports.

## Main functional areas

### Client registry

The system included a central client database with detailed client profiles, identification-related fields, contact/status information, photos, documents, notes, and historical service activity. The goal was to make the client’s institutional history searchable and easier to follow across different service types.

### Service usage tracking

HÜFNYI supported multiple homeless-care service workflows, including:

- client reception / intake,
- daytime warming shelter usage,
- temporary accommodation / seasonal capacity tracking,
- street social work,
- crisis service administration,
- tea distribution rounds,
- employment-support related administration,
- needs assessment and follow-up documentation.

The system was not just a list of people. It recorded when and how services were used, which made later reporting and institutional statistics possible.

### Case management and professional notes

Staff could record client-related events, professional notes, case-management steps, assessments, and follow-up information. This helped preserve the context of ongoing support work and made it easier to continue a case even when multiple staff members were involved.

### Reporting and statistics

A major part of the system was reporting. The codebase contains many report-oriented modules for daily, monthly, yearly, statistical, and service-specific summaries.

The system supported:

- service usage summaries,
- attendance and capacity reports,
- client statistics,
- operational summaries,
- PDF report generation,
- Excel export workflows,
- chart-based statistics,
- periodic/cron-style generated reports.

### PDF and Excel export

The application used legacy libraries such as **FPDF** and **PHPExcel** to generate printable documents and spreadsheet exports. These exports were important because the system was built around real administrative work, where offline reporting, archiving, and institutional documentation were part of the workflow.

### Map-based and field-work modules

The system included map-related functionality and separate modules for crisis/field-work use cases. These parts were meant to support location-aware social work, public-space observations, crisis points, and field-service administration.

### Stock, donation, and operational records

HÜFNYI also contained modules for internal operational administration, including stock/adonation-related records and service-side tracking. This shows that the system grew beyond client records into a broader institution-management tool.

### Internal administration

The application included internal user/session handling, permission-level checks, administrative pages, logging-style views, and staff-facing dashboards. The architecture reflects a custom internal tool that evolved over time around daily operational needs.

## Technology stack

The original system reflects the PHP/MySQL development style of its time:

- procedural PHP,
- MySQL,
- legacy `mysql_*` database calls,
- session-based authentication,
- FPDF for PDF generation,
- PHPExcel for spreadsheet exports,
- JpGraph for charts,
- jQuery and Bootstrap-era admin UI assets,
- Google Maps integration,
- custom PHP modules for reports, exports, forms, and service workflows.

## Repository status

This repository is provided for portfolio and historical documentation purposes only.

It should **not** be deployed publicly or used with real personal data. The codebase contains legacy patterns that are unsafe by modern standards, including old PHP APIs, direct SQL construction in many places, outdated dependency versions, and mixed presentation/business logic.

The value of the project is in the product thinking, domain modelling, workflow coverage, and the amount of real-world functionality implemented — not in using the code as a modern application template.

## What was removed before publication

The original private archive was cleaned before being prepared for GitHub. This public package intentionally excludes or sanitizes:

- real uploaded client files,
- real client photos,
- generated reports and exports,
- database dumps and backups,
- temporary/trash/cache folders,
- local credentials,
- API keys,
- old personal/contact targets,
- unrelated legacy content,
- unnecessary binary/generated artifacts.

Runtime folders are kept only as empty placeholders where useful for understanding the original structure.

## What this project demonstrates

This archive demonstrates experience with:

- building a full custom business application from scratch,
- modelling complex real-world workflows,
- client registry and case-management logic,
- service usage tracking,
- report and export generation,
- administrative dashboards,
- role/permission-based internal tools,
- field-work and map-based modules,
- long-term maintenance of a growing legacy system,
- turning institutional paper workflows into software.

## Modernization note

A modern version of this system should be rebuilt rather than patched directly. A safe rewrite would use a current framework and architecture, for example:

- Laravel or another modern backend framework,
- migrations and typed data models,
- ORM/prepared queries,
- modern password hashing,
- role-based authorization,
- structured audit logging,
- GDPR-aware data handling,
- isolated private file storage,
- automated tests,
- modern PDF/export generation,
- clean separation between domain logic, controllers, views, and assets.

The legacy source can still be useful as a reference for workflows, modules, report requirements, and domain structure.

## License

No open-source license is included by default. All rights remain with the original author unless a license is added later.
