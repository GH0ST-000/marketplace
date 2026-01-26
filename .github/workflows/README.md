# GitHub Actions Workflows

## Tests Workflow

The `tests.yml` workflow runs on every push and pull request to the main/master branch.

### What it does:

1. **Sets up PHP 8.4** with required extensions
2. **Sets up Node.js 20** for building frontend assets
3. **Installs Composer dependencies**
4. **Installs NPM dependencies**
5. **Builds frontend assets** (critical for tests that render views with Vite)
6. **Creates test database** (SQLite in-memory)
7. **Runs migrations**
8. **Executes all tests**

### Why building assets is important:

The `/public/build` directory is gitignored (as it should be). In CI, tests that render views will fail with `ViteManifestNotFoundException` if assets aren't built first. This is why step 6 (`npm run build`) is crucial.

### Local vs CI:

- **Local**: You typically run `npm run dev` which creates the manifest
- **CI**: We need to run `npm run build` to create production assets before tests

