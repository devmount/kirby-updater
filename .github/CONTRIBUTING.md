# Contributing to this project

First off, thanks for taking the time to contribute! You are awesome! :tada::clap: Please read the following guidelines if you are planning to contribute to this project and follow our [Code of Conduct](CODE_OF_CONDUCT.md).

## Table Of Contents

- [Table Of Contents](#table-of-contents)
- [General Guidelines](#general-guidelines)
- [How to contribute](#how-to-contribute)
  - [Asking Questions](#asking-questions)
  - [Reporting Bugs](#reporting-bugs)
  - [Suggesting Enhancements](#suggesting-enhancements)
  - [Provide Code via Pull Requests](#provide-code-via-pull-requests)
    - [Coding Style](#coding-style)
    - [Git Commit Messages](#git-commit-messages)

## General Guidelines

These guidelines apply to every kind of contribution, be it code, documentation or anything else.

1. **You are responsible for what you submit.** No matter which tools you used, you must understand your submission and be able to explain it, at least at a high level, without the use of AI.
2. **Talk to the maintainer first.** Discuss your plans in a new or existing issue and wait for the maintainer to agree on a solution before you start working. Pull requests without a previously discussed issue will be closed.
3. **Avoid comprehension debt.** Follow the established architecture, formatting and code organization, and use the existing languages, frameworks and libraries. Ask before rewriting existing work or adding new dependencies. The maintainer has the final word on these.
4. **Keep your changeset small and focused.** Every change should directly address the issue being solved, so don't include unrelated refactoring or drive-by "improvements". Aim for less than 500 lines across as few files as possible to keep it reviewable.
5. **Expect your level of effort to be mirrored.** If an agent wrote your patch in 5 minutes, don't expect a human to spend hours reviewing it. If an LLM was used, please disclose how much was LLM generated and what was manual work.
6. **Include tests and relevant documentation.** If the affected area has no tests, propose adding them.
7. **Explain your changes.** Briefly describe your understanding of the problem and your approach in the pull request or the related issue. This makes reviewing a lot easier.

## How to contribute

### Asking Questions

Please don't use issues for questions. Ask them in [the discussions](https://github.com/devmount/kirby-updater/discussions) instead, where the community can help as well.

### Reporting Bugs

Before creating bug reports, please make sure there isn't already [an existing issue](https://github.com/devmount/kirby-updater/issues?q=state%3Aopen%20type%3ABug) describing your problem. Create the new issue and provide the necessary information by filling in [the bug-report template](https://github.com/devmount/kirby-updater/issues/new?template=bug_report.md).

Please don't report vulnerabilities in public issues, follow the [security policy](../SECURITY.md) instead.

### Suggesting Enhancements

Enhancement suggestions are also tracked as [GitHub issues](https://github.com/devmount/kirby-updater/issues). Before creating enhancement suggestions, please check [the existing issues](https://github.com/devmount/kirby-updater/issues?q=state%3Aopen%20type%3AFeature) as you might find out that you don't need to create one. When you are creating an enhancement suggestion, please include as many details as possible. Fill in [the feature-request template](https://github.com/devmount/kirby-updater/issues/new?template=feature_request.md), including the steps that you imagine you would take if the feature you're requesting existed.

### Provide Code via Pull Requests

To set up a local development environment, follow the steps [in the README](../README.md#development). Make sure your pull request follows the [general guidelines](#general-guidelines) above and fill in [the required template](PULL_REQUEST_TEMPLATE.md). Every pull request must reference the issue it was discussed in. Please do not include issue numbers in the PR title, but add it in the PR body via "Closes #1234".

All code must pass the build and test workflows automatically running when pushing to a PR. The build fails if the committed `index.js` and `index.css` don't match a fresh build, so always run `pnpm build` and commit the result, and run `composer test` before pushing to this repo. All tests must pass to protect against regressions.

Since the plugin replaces the Kirby core, test every change to the update, restore or delete logic manually in a Kirby 6 test site and describe it in the QA log of your pull request.

#### Coding Style

There is no linter or formatter yet, so please follow the existing code:

- Use tabs for indentation
- PHP: use strict comparisons, including explicit `=== true` / `=== false` checks, and align consecutive assignments
- PHP: throw Kirby exceptions with a clear message that tells the admin what went wrong and what to do
- Vue: use the Options API and Kirby's Panel UI components (`k-*`) where possible
- Keep comments short and start them with a capital letter

#### Git Commit Messages

- Use the present tense ("Add feature" not "Added feature")
- Use the imperative mood ("Move cursor to..." not "Moves cursor to...")
- Limit the first line to 72 characters or less
- Start your commit messages with one of the following emojis:
  - ➕ when adding a file or implementing a feature
  - 🔨 when fixing a bug or issue
  - ⚡ when improving performance
  - 💄 when improving the UI or styling
  - 📜 when updating docs or readme
  - 🔒 when dealing with security
  - 🧹 when refactoring or improving code
  - ❌ when removing code or files
  - 📦 when updating dependencies or package metadata
  - ✅ when releasing a new version

Thanks a lot for your support 💚
