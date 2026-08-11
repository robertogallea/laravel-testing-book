# Changelog

Mapping between this repository's tags and the chapters and stages of *Laravel
Testing - Deploy Without Fear or Compromise*. Only the example Laravel project
(`code/`, a multi-tenant Workspace/Project/Task management SaaS) is versioned
here. This changelog is self-contained and does not link to book-source
documents outside this repository.

## How this history was reconstructed

The book repository contained the FINAL codebase in one commit (`Initial
version`). This history was reconstructed backwards, chapter by chapter (and
stage by stage where the specification calls for it), by identifying which set
of files belongs to each stage from the book's requirements and writing-stage
notes, its progress notes, and direct inspection of the final code.

Declared decisions and simplifications:

- **Scope:** only `code/`. The book itself (`chapters/`, `book.md`, and so on)
  is not in this repository.
- **Constant `composer.json` and `composer.lock`:** no original Git history
  exists from which to derive a historically accurate lockfile for every tag
  (for example, without `laravel/sanctum` before chapter 2). Reconstructing it
  manually would be neither verifiable nor useful, so both files remain at
  their final-version contents from `chapter-00` onwards.
- **English text from the beginning:** `it()` descriptions, comments, and
  variables are English in every commit, including the earliest stages. In the
  actual project history, the chapter 4, 5, and 6 tests were originally written
  with Italian `it()` descriptions and renamed in a later revision (2026-07-02).
  Since this is neither a behavior nor a structural change, the reconstruction
  does not add dedicated tags for it and shows the final wording directly.
- **Chapters without `code/` changes:** 0, 8, 9, 10, and 11. This was verified
  from the specifications (no stage instructs a code change) and the final
  code (no `.github/workflows/`, mutation-testing configuration, or
  parallelization artefact in `tests/Pest.php`). These tags therefore point to
  the same commit as the previous chapter with actual code (7).
- **`maintenance-chapter-04-addendum`:** a post-book change described in the
  book notes (`WorkspaceRole::canUpdateProjects()`, a `ProjectPolicy` refactor,
  and the first real test in `tests/Unit`). It does not belong to a chapter
  stage, so it has a separate tag at the end of the timeline.
- **`maintenance-enum-case-bindings`:** a later maintenance revision that
  passes backed enum cases directly to Laravel APIs that serialize them for SQL
  bindings and JSON assertions. It also does not correspond to one book stage.
- **Files that evolve across stages or chapters:** some files are created in
  one stage and changed in a later stage, sometimes in a different chapter (for
  example, `CompleteTask.php` is created in chapter 4 step 1 without an event
  or guard; an event is added in chapter 5 step 3 and the idempotency guard in
  chapter 7 step 3). Every tag shows the state that belongs to that point in
  the narrative, not the final state.

## Verification

For every tag: no PHP syntax errors (`php -l` over all files), migrations run
from scratch (`php artisan migrate:fresh`), the Pest suite passes with the
expected test count for that stage, and no later-chapter capability is present
early. Sample checks include no Sanctum/Action/Policy in chapter 1, no
Mail/Notification/Event in chapters 2 and 4, and no `scopeNotArchived`,
idempotency guard, `canUpdateProjects`, or real `tests/Unit` before their
respective stages.

## Tag-to-chapter/stage map

| Tag | Chapter/Stage | Description |
|---|---|---|
| `chapter-00` | 0 - Introduction | No application code: minimal Laravel skeleton (configuration, users/cache/jobs migrations, and the vanilla User model). Editorial chapter. |
| `chapter-01-step-01` | 1, Step 1 | Opening scenario and the fragile-test problem: enum, models, migrations, initial factories, inline `CompleteTaskController`, `FragileCompleteTaskTest`, and `CompleteTaskTest`. |
| `chapter-01-step-04` | 1, Step 4 | Pest versus PHPUnit: `CompleteTaskPhpUnitTest`, the same scenario in PHPUnit style. |
| `chapter-01` | 1 - Test behavior, not implementation | Complete chapter. |
| `chapter-02-step-01` | 2, Step 1 | Sanctum, `User` (`HasApiTokens`, `belongsToWorkspace`, and `roleIn`), `EnsureProjectMember`, `routes/api.php`, and `Auth/AuthenticationTest`. |
| `chapter-02-step-02` | 2, Step 2 | `ListProjectTasksController` (without archived-task filtering), project page, `StoreProjectController`, `EnsureWorkspaceMember`, and `ResponseAssertionsTest`. |
| `chapter-02-step-03` | 2, Step 3 | `StoreTaskRequest` and `StoreTaskController`, plus `TaskValidationTest` (including the false positive). |
| `chapter-02-step-04` | 2, Step 4 | Inline `ProjectPolicy`, `UpdateProjectController`, and `AccessControlTest`. |
| `chapter-02-step-05` | 2, Step 5 | Workspace-logo upload: `logo_path` migration, `UpdateWorkspaceLogoRequest`, controller, and `FileUploadTest`. |
| `chapter-02-step-06` | 2, Step 6 | `RoleDatasetTest`, `ApiSnapshotTest`, and its snapshot. 31 passing tests. |
| `chapter-02` | 2 - Feature tests that build confidence | Complete chapter. |
| `chapter-03-step-02` | 3, Step 2 | `TaskFactory` states: `completed()` and `archived()`. |
| `chapter-03-step-03` | 3, Step 3 | `FactoryGraphTest` created: complete graph, redundant chain, `has()`, and `for()`. |
| `chapter-03-step-04` | 3, Step 4 | `FactoryGraphTest` extended with `sequence()`. 39 passing tests. |
| `chapter-03` | 3 - Factories and realistic states | Complete chapter. |
| `chapter-04-step-01` | 4, Step 1 | `Actions/CompleteTask` extracted (without event or guard); `CompleteTaskController` delegates to it. |
| `chapter-04-step-02` | 4, Step 2 | `Actions/InviteUserToWorkspace` (pivot only) and `InviteUserToWorkspaceTest`. |
| `chapter-04-step-03` | 4, Step 3 | `PaymentGateway`, `PaymentFailedException`, `ActivateSubscription`, `subscribed_at` migration, and `ActivateSubscriptionTest`. |
| `chapter-04-step-04` | 4, Step 4 | `CompleteTaskActionTest` only; no new application code. |
| `chapter-04-step-05` | 4, Step 5 | `MemberNotifier`, `ActivityRecorder`, `ArchiveProjectTasks`, `ArchiveProject`, and the `archived_at` migration. 47 passing tests. |
| `chapter-04` | 4 - Testing actions and use cases | Complete chapter. |
| `chapter-05-step-02` | 5, Step 2 | `WorkspaceInvitationMail` and view; `InviteUserToWorkspace` updated with mail delivery and a guard. |
| `chapter-05-step-03` | 5, Step 3 | `TaskAssignedNotification` and `AssignTask`; `TaskStatusChanged` and `CompleteTask` updated; `FragileCompleteTaskTest` retrofitted and snapshot updated for `assigned_to`. |
| `chapter-05-step-04` | 5, Step 4 | `GenerateProjectReport` skeleton, `QueueProjectReport`, and `QueueProjectReportTest`. |
| `chapter-05-step-05` | 5, Step 5 | `WebhookNotifier` and `WebhookNotifierTest`. 56 passing tests. |
| `chapter-05` | 5 - Faking mail, notifications, queues, and events | Complete chapter. |
| `chapter-06-step-01` | 6, Step 1 | Real `GenerateProjectReport::handle()`, `ProjectReport`, and the `project_reports` migration. |
| `chapter-06-step-02` | 6, Step 2 | `WeeklySummaryReporter` and `SendWeeklyWorkspaceSummary`. |
| `chapter-06-step-03` | 6, Step 3 | `ExternalSyncService`, `SyncFailureNotifier`, and `SyncWorkspaceWithExternalService` without middleware. |
| `chapter-06-step-04` | 6, Step 4 | `ExportWorkspaceData`, `DeliverWorkspaceExport`, `ExportReporter`, `ExportWorkspace` (chain), and `ExportAllWorkspaces` (batch). |
| `chapter-06-step-05` | 6, Step 5 | `SyncWorkspaceWithExternalService` with `middleware()` and `WithoutOverlapping`. 67 passing tests. |
| `chapter-06` | 6 - Testing jobs and failures | Complete chapter. |
| `chapter-07-step-02` | 7, Step 2 | TICKET-4821 regression: `Task::scopeNotArchived`, `ListProjectTasksController` fix, and `ArchivedTasksVisibilityTest`. |
| `chapter-07-step-03` | 7, Step 3 | TICKET-5099 regression: idempotency guard in `CompleteTask::handle()` and `DuplicateTaskCompletionTest`. 69 passing tests. |
| `chapter-07` | 7 - Regression tests for real bugs | Complete chapter. |
| `chapter-08` | 8 - Making the suite fast | No code: all stages are text-only (profiling, database, parallelization, external dependencies, and selective execution are treated in prose and CLI examples). |
| `chapter-09` | 9 - CI checklist | No code: the GitHub Actions workflow shown in the book is illustrative and not applied to this repository. |
| `chapter-10` | 10 - Conclusion | No code; editorial chapter. |
| `chapter-11` | 11 - Mutation testing and real test quality | No code: illustrative examples are not applied to `code/`; `pest-plugin-mutate` is in `composer.lock` only as a transitive dependency required by Pest 4.7. |
| `maintenance-chapter-04-addendum` | Maintenance (post-book, chapter 4) | `WorkspaceRole::canUpdateProjects()`, `ProjectPolicy` delegates to the pure rule, and the first real unit test in `tests/Unit/WorkspaceRoleTest.php`. 70 passing tests (69 feature and 1 unit). |
| `maintenance-enum-case-bindings` | Maintenance (post-book) | `WorkspaceRole` and `TaskStatus` are passed as enum cases in queries, pivot operations, and JSON assertions that accept backed enums. 70 passing tests. |
| `final` | - | Final state, identical to `maintenance-enum-case-bindings`; includes the maintenance revision that passes enum cases directly to compatible Laravel APIs. | - |

## Files not attributable to a specific chapter

None. Every final-codebase file is assigned to a chapter or stage in the table
above, or classified as pre-chapter-1 scaffold (framework configuration,
users/cache/jobs migrations, default User model, and default views/assets at
`chapter-00`).
