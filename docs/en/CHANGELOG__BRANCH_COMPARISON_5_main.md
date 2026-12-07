# Breaking changes: 5 -> main

Compared: `5` (3d13826) -> `main` (d2305cc), generated 2026-12-07.

## Summary

`main` requires Silverstripe framework 6 and converts the `MaxUploadSizeTester` build task to the new Silverstripe 6 command-based BuildTask API.

## Breaking changes

### PHP

- `Sunnysideup\MaxUploadSizeIncreaser\MaxUploadSizeTester`: `run($request)` was removed and replaced by `protected function execute(InputInterface $input, PolyOutput $output): int`. Any code that calls or overrides `run()` will break. Override or call `execute()` instead.
- `MaxUploadSizeTester`: the config static `$segment` (`max-upload-size-tester`) was removed. It is replaced by `protected static string $commandName = 'max-upload-size-tester'`. The command name stays the same, but the task is now run as a CLI command (`sake tasks:max-upload-size-tester`) or through the new task URL scheme. Old `dev/tasks/max-upload-size-tester` links or scripts may need updating.
- `MaxUploadSizeTester`: `$title` is now typed (`protected string $title`) and `$description` is now `protected static string $description`. Subclasses that declare these properties with the old signatures will cause fatal errors. Update the declarations to match.
- Output now goes through `PolyOutput` instead of `echo`. Code that captured echoed output may behave differently.

### Composer

- `silverstripe/framework` constraint changed from `^4.0 || ^5.0` to `^6.3.10`. Silverstripe 4 and 5 sites can no longer install this branch. Upgrade to framework 6 first.
- `silverstripe/asset-admin` `^3.0` is now a required dependency (it was not declared before). It is installed automatically, but it may conflict with other version constraints in your project.
