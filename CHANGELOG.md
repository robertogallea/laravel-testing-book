# Changelog

Mappa tra i tag di questo repository e i capitoli/fasi del libro *Laravel Testing
- Deploy senza paura e senza compromessi*. Solo `code/` (il progetto Laravel di
esempio, il SaaS di gestione progetti multi-tenant con Workspace/Project/Task)
e' versionato qui: il testo del libro e la relativa documentazione vivono nel
repository del libro (`laravel-testing/`, presumendo un checkout come sibling
di questo repository per i link qui sotto).

## Come e' stata ricostruita questa storia

Il repository del libro conteneva lo stato FINALE della codebase in un unico
commit (`Initial version`). Questa storia e' stata ricostruita a ritroso
capitolo per capitolo (fase per fase dove la specifica del capitolo lo
prevede), deducendo quale sottoinsieme di file corrispondesse a quale stadio
da: le sezioni "Requisiti"/"Fasi di scrittura" di ogni `docs/chapters/chapter-N/
capitolo-N.md`, le note di avanzamento del libro, e l'ispezione diretta del
codice finale.

Decisioni e semplificazioni dichiarate:

- **Ambito**: solo `code/`. Il libro stesso (`chapters/`, `book.md`, ecc.) non
  e' in questo repository.
- **`composer.json`/`composer.lock` costanti**: non esiste uno storico Git
  originale da cui derivare un lockfile storicamente accurato per ogni tag
  (es. senza `laravel/sanctum` prima del capitolo 2); ricrearlo a mano per
  ogni tag non sarebbe stato ne' verificabile ne' utile. Restano quindi
  identici alla versione finale fin dal tag `chapter-00`.
- **Testo in inglese fin dall'inizio**: descrizioni `it()`, commenti e
  variabili sono gia' in inglese in ogni commit, comprese le fasi piu'
  antiche. Nella storia reale del progetto, i test dei capitoli 4/5/6 sono
  stati scritti in origine con descrizioni `it()` in italiano e rinominati in
  inglese in una revisione successiva (2/7/2026): non essendo un cambiamento
  di comportamento ne' di struttura, questa ricostruzione non introduce tag
  dedicati a quella revisione e mostra direttamente il testo finale.
- **Capitoli senza modifiche a `code/`**: 0, 8, 9, 10, 11. Verificato
  ispezionando le specifiche (nessuna fase vi istruisce a modificare
  `code/`) e il codice finale (nessun `.github/workflows/`, nessuna
  configurazione di mutation testing applicata, nessun artefatto di
  parallelizzazione in `tests/Pest.php`). Questi tag puntano allo stesso
  commit del capitolo precedente con codice reale (7).
- **`maintenance-chapter-04-addendum`**: un cambiamento dichiarato nelle note
  del libro come avvenuto *dopo* la stesura completa dei 12 capitoli
  (`WorkspaceRole::canUpdateProjects()`, refactor di `ProjectPolicy`, il primo
  vero test in `tests/Unit`). Non e' riconducibile a nessuna fase di nessun
  capitolo, quindi e' un tag a parte, cronologicamente in coda.
- **File che si evolvono su piu' fasi/capitoli**: alcuni file vengono creati
  in una fase e modificati in una fase successiva, anche di un capitolo
  diverso (es. `CompleteTask.php`: creato cap. 4 fase 1 senza evento ne'
  guardia, evento aggiunto cap. 5 fase 3, guardia di idempotenza aggiunta
  cap. 7 fase 3). Ogni tag mostra lo stato del file esattamente come sarebbe
  dovuto essere a quel punto della narrazione, non lo stato finale.

## Verifica

Per ogni tag: nessun errore di sintassi PHP (`php -l` su tutti i file),
migrazioni eseguibili da zero (`php artisan migrate:fresh`), suite Pest verde
con il numero di test atteso per quello stadio, e nessuna funzionalita' di
capitoli successivi presente in anticipo (verificato a campione: niente
Sanctum/Action/Policy al cap. 1, niente Mail/Notification/Event/Job al cap. 2
e 4, niente `scopeNotArchived`/guardia di idempotenza al cap. 6, niente
`canUpdateProjects`/`tests/Unit` reale prima dell'addendum).

## Mappa tag -> capitolo/fase

| Tag | Capitolo/Fase | Descrizione | Specifica |
|---|---|---|---|
| `chapter-00` | 0 - Introduzione | Nessun codice applicativo: scheletro Laravel minimo (config, migrazioni users/cache/jobs, modello User vanilla). Capitolo editoriale. | [capitolo-0.md](../laravel-testing/docs/chapters/chapter-0/capitolo-0.md) |
| `chapter-01-step-01` | 1, Fase 1 | Apertura e il problema dei test fragili: enum, modelli, migrazioni, factory iniziali, `CompleteTaskController` inline, `FragileCompleteTaskTest`/`CompleteTaskTest`. | [capitolo-1.md](../laravel-testing/docs/chapters/chapter-1/capitolo-1.md) |
| `chapter-01-step-04` | 1, Fase 4 | Pest vs PHPUnit: `CompleteTaskPhpUnitTest`, stesso scenario in stile PHPUnit. | [capitolo-1.md](../laravel-testing/docs/chapters/chapter-1/capitolo-1.md) |
| `chapter-01` | 1 - Testare il comportamento, non l'implementazione | Capitolo completo. | [capitolo-1.md](../laravel-testing/docs/chapters/chapter-1/capitolo-1.md) |
| `chapter-02-step-01` | 2, Fase 1 | Sanctum, `User` (HasApiTokens/belongsToWorkspace/roleIn), `EnsureProjectMember`, `routes/api.php`, `Auth/AuthenticationTest`. | [capitolo-2.md](../laravel-testing/docs/chapters/chapter-2/capitolo-2.md) |
| `chapter-02-step-02` | 2, Fase 2 | `ListProjectTasksController` (senza filtro archiviati), pagina progetto, `StoreProjectController`, `EnsureWorkspaceMember`, `ResponseAssertionsTest`. | [capitolo-2.md](../laravel-testing/docs/chapters/chapter-2/capitolo-2.md) |
| `chapter-02-step-03` | 2, Fase 3 | `StoreTaskRequest`/`StoreTaskController`, `TaskValidationTest` (incluso il falso positivo). | [capitolo-2.md](../laravel-testing/docs/chapters/chapter-2/capitolo-2.md) |
| `chapter-02-step-04` | 2, Fase 4 | `ProjectPolicy` (versione inline), `UpdateProjectController`, `AccessControlTest`. | [capitolo-2.md](../laravel-testing/docs/chapters/chapter-2/capitolo-2.md) |
| `chapter-02-step-05` | 2, Fase 5 | Upload logo workspace: migrazione `logo_path`, `UpdateWorkspaceLogoRequest`/`Controller`, `FileUploadTest`. | [capitolo-2.md](../laravel-testing/docs/chapters/chapter-2/capitolo-2.md) |
| `chapter-02-step-06` | 2, Fase 6 | `RoleDatasetTest`, `ApiSnapshotTest` + snapshot. 31 test verdi. | [capitolo-2.md](../laravel-testing/docs/chapters/chapter-2/capitolo-2.md) |
| `chapter-02` | 2 - Feature test che danno fiducia | Capitolo completo. | [capitolo-2.md](../laravel-testing/docs/chapters/chapter-2/capitolo-2.md) |
| `chapter-03-step-02` | 3, Fase 2 | `TaskFactory` con stati `completed()`/`archived()`. | [capitolo-3.md](../laravel-testing/docs/chapters/chapter-3/capitolo-3.md) |
| `chapter-03-step-03` | 3, Fase 3 | `FactoryGraphTest` creato: grafo completo, catena ridondante, `has()`/`for()`. | [capitolo-3.md](../laravel-testing/docs/chapters/chapter-3/capitolo-3.md) |
| `chapter-03-step-04` | 3, Fase 4 | `FactoryGraphTest` esteso con `sequence()`. 39 test verdi. | [capitolo-3.md](../laravel-testing/docs/chapters/chapter-3/capitolo-3.md) |
| `chapter-03` | 3 - Factory e stati realistici | Capitolo completo. | [capitolo-3.md](../laravel-testing/docs/chapters/chapter-3/capitolo-3.md) |
| `chapter-04-step-01` | 4, Fase 1 | `Actions/CompleteTask` estratta (senza evento ne' guardia); `CompleteTaskController` delega. | [capitolo-4.md](../laravel-testing/docs/chapters/chapter-4/capitolo-4.md) |
| `chapter-04-step-02` | 4, Fase 2 | `Actions/InviteUserToWorkspace` (solo pivot), `InviteUserToWorkspaceTest`. | [capitolo-4.md](../laravel-testing/docs/chapters/chapter-4/capitolo-4.md) |
| `chapter-04-step-03` | 4, Fase 3 | `PaymentGateway`, `PaymentFailedException`, `ActivateSubscription`, migrazione `subscribed_at`, `ActivateSubscriptionTest`. | [capitolo-4.md](../laravel-testing/docs/chapters/chapter-4/capitolo-4.md) |
| `chapter-04-step-04` | 4, Fase 4 | `CompleteTaskActionTest` (solo test, nessun nuovo codice applicativo). | [capitolo-4.md](../laravel-testing/docs/chapters/chapter-4/capitolo-4.md) |
| `chapter-04-step-05` | 4, Fase 5 | `MemberNotifier`, `ActivityRecorder`, `ArchiveProjectTasks`, `ArchiveProject`, migrazione `archived_at`. 47 test verdi. | [capitolo-4.md](../laravel-testing/docs/chapters/chapter-4/capitolo-4.md) |
| `chapter-04` | 4 - Testare action e use case | Capitolo completo. | [capitolo-4.md](../laravel-testing/docs/chapters/chapter-4/capitolo-4.md) |
| `chapter-05-step-02` | 5, Fase 2 | `Mail/WorkspaceInvitationMail` + vista; `InviteUserToWorkspace` modificata (mail + guardia). | [capitolo-5.md](../laravel-testing/docs/chapters/chapter-5/capitolo-5.md) |
| `chapter-05-step-03` | 5, Fase 3 | `TaskAssignedNotification`+`AssignTask`; `TaskStatusChanged`+`CompleteTask` modificata; retrofit di `FragileCompleteTaskTest` e snapshot per la colonna `assigned_to`. | [capitolo-5.md](../laravel-testing/docs/chapters/chapter-5/capitolo-5.md) |
| `chapter-05-step-04` | 5, Fase 4 | `GenerateProjectReport` (scheletro), `QueueProjectReport`, `QueueProjectReportTest`. | [capitolo-5.md](../laravel-testing/docs/chapters/chapter-5/capitolo-5.md) |
| `chapter-05-step-05` | 5, Fase 5 | `WebhookNotifier`, `WebhookNotifierTest`. 56 test verdi. | [capitolo-5.md](../laravel-testing/docs/chapters/chapter-5/capitolo-5.md) |
| `chapter-05` | 5 - Fake di mail, notification, queue, event | Capitolo completo. | [capitolo-5.md](../laravel-testing/docs/chapters/chapter-5/capitolo-5.md) |
| `chapter-06-step-01` | 6, Fase 1 | `GenerateProjectReport::handle()` reale, `ProjectReport`, migrazione `project_reports`. | [capitolo-6.md](../laravel-testing/docs/chapters/chapter-6/capitolo-6.md) |
| `chapter-06-step-02` | 6, Fase 2 | `WeeklySummaryReporter`, `SendWeeklyWorkspaceSummary`. | [capitolo-6.md](../laravel-testing/docs/chapters/chapter-6/capitolo-6.md) |
| `chapter-06-step-03` | 6, Fase 3 | `ExternalSyncService`, `SyncFailureNotifier`, `SyncWorkspaceWithExternalService` (senza middleware). | [capitolo-6.md](../laravel-testing/docs/chapters/chapter-6/capitolo-6.md) |
| `chapter-06-step-04` | 6, Fase 4 | `ExportWorkspaceData`, `DeliverWorkspaceExport`, `ExportReporter`, `ExportWorkspace` (chain), `ExportAllWorkspaces` (batch). | [capitolo-6.md](../laravel-testing/docs/chapters/chapter-6/capitolo-6.md) |
| `chapter-06-step-05` | 6, Fase 5 | `SyncWorkspaceWithExternalService` + `middleware()` con `WithoutOverlapping`. 67 test verdi. | [capitolo-6.md](../laravel-testing/docs/chapters/chapter-6/capitolo-6.md) |
| `chapter-06` | 6 - Testare job e fallimenti | Capitolo completo. | [capitolo-6.md](../laravel-testing/docs/chapters/chapter-6/capitolo-6.md) |
| `chapter-07-step-02` | 7, Fase 2 | Regressione TICKET-4821: `Task::scopeNotArchived`, fix `ListProjectTasksController`, `ArchivedTasksVisibilityTest`. | [capitolo-7.md](../laravel-testing/docs/chapters/chapter-7/capitolo-7.md) |
| `chapter-07-step-03` | 7, Fase 3 | Regressione TICKET-5099: guardia di idempotenza in `CompleteTask::handle()`, `DuplicateTaskCompletionTest`. 69 test verdi. | [capitolo-7.md](../laravel-testing/docs/chapters/chapter-7/capitolo-7.md) |
| `chapter-07` | 7 - Test di regressione su bug reali | Capitolo completo. | [capitolo-7.md](../laravel-testing/docs/chapters/chapter-7/capitolo-7.md) |
| `chapter-08` | 8 - Rendere la suite veloce | Nessun codice (tutte le fasi text-only: profiling, DB, parallelizzazione, dipendenze esterne, esecuzione selettiva sono trattate a livello di prosa/CLI). | [capitolo-8.md](../laravel-testing/docs/chapters/chapter-8/capitolo-8.md) |
| `chapter-09` | 9 - Checklist CI | Nessun codice (il workflow GitHub Actions mostrato nel libro e' un artefatto illustrativo, non applicato al repository). | [capitolo-9.md](../laravel-testing/docs/chapters/chapter-9/capitolo-9.md) |
| `chapter-10` | 10 - Conclusione | Nessun codice (capitolo editoriale). | [capitolo-10.md](../laravel-testing/docs/chapters/chapter-10/capitolo-10.md) |
| `chapter-11` | 11 - Mutation testing e qualita' reale dei test | Nessun codice (esempi illustrativi non applicati a `code/`; `pest-plugin-mutate` presente in `composer.lock` solo come dipendenza transitiva obbligatoria di Pest 4.7). | [capitolo-11.md](../laravel-testing/docs/chapters/chapter-11/capitolo-11.md) |
| `maintenance-chapter-04-addendum` | Manutenzione (post-libro, cap. 4) | `WorkspaceRole::canUpdateProjects()`, `ProjectPolicy` delega alla regola pura, primo vero test in `tests/Unit/WorkspaceRoleTest.php`. 70 test verdi (69 feature + 1 unit). | [capitolo-4.md](../laravel-testing/docs/chapters/chapter-4/capitolo-4.md) |
| `final` | - | Stato finale, identico a `maintenance-chapter-04-addendum`: corrisponde esattamente a `code/` nel repository del libro. | - |

## File non riconducibili a un capitolo specifico

Nessuno. Ogni file della codebase finale e' stato attribuito a un capitolo o
fase secondo la tabella sopra, oppure classificato come scaffold pre-capitolo-1
(config di framework, migrazioni users/cache/jobs, modello `User` vanilla,
viste/asset di default, ecc., tutti nel tag `chapter-00`).
