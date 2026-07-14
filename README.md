# Laravel Testing - Companion Application

This is the example application for the book **"Laravel Testing - Deploy without fear and without compromise"**. It is a small, realistic **multi-tenant project management SaaS** that every chapter of the book refers to, extends, and tests.

The application itself is not the point. It exists to give every testing technique discussed in the book a concrete, working piece of code to apply to, so that snippets in the text are never invented in isolation: they are extracts of the code you can find and run here.

## Domain model

The app models a small subset of a project management tool:

- **Workspace** - the tenant. Isolates the data of one organization, can have a logo and a subscription (`subscribed_at`).
- **User** - belongs to one or more workspaces with a role: `owner`, `member`, or `guest` (see `App\Enums\WorkspaceRole`).
- **Project** - belongs to a workspace, can be archived (`archived_at`).
- **Task** - belongs to a project, with a state machine: `draft`, `in progress`, `completed`, `archived` (see `App\Enums\TaskStatus`). Tasks can be assigned to a user and drive several examples around jobs, events, and notifications.

These four entities, their roles, and their states are reused consistently across every chapter and every test in this repository.

## What lives here

- `app/Actions` - single-purpose, testable use cases (completing a task, archiving a project, inviting a user, activating a subscription, exporting workspace data, and more). These are the running example for the chapter on testing actions and use cases.
- `app/Jobs` - queued jobs covering synchronous execution in tests, retries and failures, job chains and batches, and overlap prevention (`WithoutOverlapping`).
- `app/Events`, `app/Notifications`, `app/Mail` - the pieces exercised by `Event::fake()`, `Notification::fake()`, and `Mail::fake()` throughout the book.
- `app/Services` - small interfaces (payment gateway, external sync, webhook notifier, weekly summary reporter, ...) injected into actions and jobs so they can be doubled or faked in tests without reaching the network.
- `app/Http` - controllers, form requests, and middleware (`EnsureWorkspaceMember`, `EnsureProjectMember`) used for the feature tests around HTTP responses, validation, and access control.
- `app/Policies` - authorization rules for projects, used together with the `WorkspaceRole` enum in access-control tests.
- `database/factories` and `database/migrations` - realistic factories with states, used to build the fixtures for every test.
- `tests/Feature` - the vast majority of the suite. Each file maps to one or more sections of the book: HTTP and validation, database effects, factories, actions, fakes, jobs and failures, regression tests reproducing real bugs, and more.
- `tests/Unit` - a single, deliberately pure unit test (`WorkspaceRoleTest`), used in the book to draw a concrete line between unit and feature tests.
- `tests/.pest/snapshots` - snapshot tests used in the chapter on trustworthy feature tests.

## Requirements and setup

- PHP 8.3+
- Laravel 13
- Pest 4

These versions are declared in the book's introductory chapter and are binding for every snippet in the text: the code here must never drift from them.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

By default the app runs against a SQLite database and tests run in-memory, so no external database service is required to follow along with the book.

## Running the tests

```bash
./vendor/bin/pest
```

The suite is green (70 tests) at every stage of the book. If a chapter changes behavior in `app/`, the corresponding test file is updated in the same step, and the relevant snippet in the chapter text is kept in sync.

Useful variations, also covered in the book:

```bash
./vendor/bin/pest --parallel      # chapter on making the suite fast
./vendor/bin/pest --coverage      # chapter on the CI checklist
./vendor/bin/pest --mutate        # chapter on mutation testing
```

## How this code relates to the book

`code/` is the single source of truth for every example. Chapters quote and comment on extracts of this code; they do not maintain a parallel, divergent version of it. If you find a mismatch between a snippet in the book and this repository, the repository wins, and the book should be corrected to match it.

This application is intentionally small and will keep growing feature by feature as new chapters introduce new testing concerns, always on top of the same four entities: Workspace, User, Project, Task.
