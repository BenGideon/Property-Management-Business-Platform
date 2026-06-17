# TODOS

Deferred work from the engineering review. Items are captured here so they don't get lost.

---

## T-1: AuditLog Admin UI Viewer

**What:** Add a read-only `/audit-logs` admin index page: paginated table of AuditLog records, filterable by entity_type, action, user, and date range.

**Why:** The audit trail story is invisible to portfolio reviewers without DB access. A single read-only CRUD view makes it visible and completes the audit feature.

**Pros:** Completes the audit trail narrative. Low effort (no service class needed — read-only). Shows the feature to interviewers.

**Cons:** Slice 12 already adds Polish + Tests + Seeders + README — this adds to an already full slice.

**Context:** The design doc explicitly flags this as "an optional Slice 12 bonus." AuditLog records are written by all 4 service classes once those slices are complete. The index should be admin-only (role: super-admin | property-manager).

**Depends on:** All slices 1–11 must be complete so audit log entries are being written.

---

## T-2: File Uploads (Lease Documents, Work Order Photos)

**What:** Laravel Storage integration (local disk driver, optional S3 in production). Attach PDFs to Leases (signed lease agreement). Attach photos to Work Orders (before/after photos).

**Why:** Real property management software always has documents. Shows the Storage + file validation + polymorphic attachment pattern, which is distinct from anything else in the current spec.

**Pros:** Demonstrates a new Laravel pattern (Storage). Makes the demo more realistic.

**Cons:** Adds file system complexity (storage link, disk config, .gitignore for storage/app/). Requires updating Slice 5 (Leases) and Slice 7 (Work Orders) models/migrations.

**Context:** Identified as Open Question #3 in the design doc. Start with local disk (not S3) to keep the demo self-contained. Add `php artisan storage:link` to the README setup steps.

**Depends on:** Slice 5 (Leases) and Slice 7 (Work Orders) complete first.

---

## T-3: Notifications (Email / Database Channel)

**What:** Laravel Notifications (built-in). Three notification classes:
- `WorkOrderAssignedNotification` — sent to the assigned technician/vendor
- `PaymentOverdueNotification` — sent to the resident when payment flips to overdue
- `LeaseExpiringSoonNotification` — sent 30 days before lease end_date

Database channel (in-app bell icon) for the demo. Mail channel optional (requires SMTP config).

**Why:** Demonstrates the Notifications pattern, which is distinct from Services, Policies, Schedulers, and other patterns already in the app. Relevant to real property management. Senior engineers recognize it as the correct Laravel idiom for event-driven messaging.

**Pros:** Shows another dimension of Laravel knowledge. Natural extension of the existing scheduler and service layer. Easy to wire to existing PaymentService::markOverdue() and LeaseService::expireAll() hooks.

**Cons:** Requires a `notifications` table migration (Laravel has a built-in one: `php artisan notifications:table`). Mail delivery requires SMTP config which adds demo setup complexity.

**Context:** Identified as Open Question #4 in the design doc. Database channel only for v1 — users can see their notifications via a `/notifications` index route.

**Depends on:** Slices 5, 7, 8 complete first.

---

## T-4: /design-review QA Pass After Slice 12

**What:** Run `/design-review` (live visual audit) against the running application after Slice 12 is complete and the seeder is populated with realistic data.

**Why:** The plan-design-review skill locked 18 design decisions (fonts, colors, component specs, interaction patterns), but those decisions were made against a spec, not a rendered UI. A visual audit against the live app is the only way to verify that Inter is loading, status badges are the right colors, the sidebar hierarchy feels right, and the Needs Attention queue looks intentional rather than alarming.

**Pros:** Closes the loop between spec and implementation. Catches rendering bugs, contrast issues, and layout problems that only appear in the browser with real data. Takes ~15 minutes with /design-review.

**Cons:** Can only run after the full app is built. Not a blocker for any slice.

**Context:** Identified during /plan-design-review (2026-06-17). Specifically: verify Needs Attention queue layout, work order board card priority stripes, resident portal outstanding balance card color (red/orange/green), and empty state Heroicon rendering.

**Depends on:** Slice 12 complete, `php artisan migrate:fresh --seed` run successfully.

---

## T-5: WCAG AA Contrast Audit for Status Badges

**What:** Audit all status badge color combinations defined in the Design System section of the plan against WCAG AA minimum contrast ratio (4.5:1 for normal text).

**Why:** The plan specifies 14 badge combinations (vacant, occupied, maintenance, reserved, emergency, high, medium, low, overdue, partial, paid, active, expired, terminated). These were chosen for visual appropriateness, but not audited for contrast compliance. The `text-gray-600` on `bg-gray-100` combinations are most at risk.

**Pros:** Ensures the app is accessible to users with color vision deficiencies. Easy to fix during Slice 12 polish (just adjust Tailwind color steps).

**Cons:** Minor. Any failing badge needs its text color darkened (e.g., text-gray-600 → text-gray-800).

**Context:** Identified during /plan-design-review (2026-06-17). Use the Colour Contrast Analyser tool or WebAIM contrast checker against the rendered badge colors. WCAG AA requires 4.5:1 for text under 18pt / 14pt bold.

**Depends on:** Status badge Blade component (`<x-status-badge>`) built in Slice 1.
