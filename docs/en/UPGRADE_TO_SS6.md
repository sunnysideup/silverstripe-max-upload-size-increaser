# Upgrade to Silverstripe CMS 6

## Requirements

- ⚠️ BREAKING CHANGE: Silverstripe 4 and 5 are no longer supported. `silverstripe/framework` is now constrained to `^6.0`. Stay on the previous module release for SS4/SS5 projects.
- ⚠️ BREAKING CHANGE: `silverstripe/asset-admin ^3.0` is now a hard requirement. The module's code and config reference `AssetAdmin`, but the dependency was not previously declared.

**🚨 CRITICAL REVIEW REQUIRED: Confirm that `silverstripe/asset-admin ^3.0` is the constraint you want, and that it matches the version your project installs.**

## `MaxUploadSizeTester` build task

`Sunnysideup\MaxUploadSizeIncreaser\MaxUploadSizeTester` is migrated to the SS6 `BuildTask` API.

- ⚠️ BREAKING CHANGE: The task no longer has a URL segment. Remove `private static $segment = 'max-upload-size-tester'`. It is replaced by `protected static string $commandName = 'max-upload-size-tester'`.
  - Run it from the CLI with `vendor/bin/sake tasks:max-upload-size-tester`. Update any scripts, cron jobs, or docs that use `dev/tasks/max-upload-size-tester`.
  - **🚨 CRITICAL REVIEW REQUIRED: Check any deployment scripts or bookmarks that call the old URL. They will break silently.**
- ⚠️ BREAKING CHANGE: `run($request)` is replaced by `execute(InputInterface $input, PolyOutput $output): int`. Subclasses or overrides of `run()` must be rewritten. Replace `echo` with `$output->writeln()` (or `$output->writeForHtml()` for HTML-only markup), and return `Command::SUCCESS`.
- ⚠️ BREAKING CHANGE: `$title` is now `protected string $title`, and `$description` is now `protected static string $description`. Update any subclass declarations to match the new types and static scope.

## Housekeeping

- `.agents/` is added to `.gitignore`.
- `composer.json` is reformatted to 4-space indentation, and `suggested` is now `[]` instead of `{}`. There is no functional impact.

## Follow-up

**🚨 CRITICAL REVIEW REQUIRED: `docs/en/FINAL_REVIEW.md` lists the `asset-admin` constraint as an open item. Resolve it, then delete that file.**

**🚨 CRITICAL REVIEW REQUIRED: The task output refers to "Also see .htaccess file in this module". Verify that the `.htaccess` file and the `AssetAdmin::max_upload_size` config still apply under SS6. The diff does not touch them.**
