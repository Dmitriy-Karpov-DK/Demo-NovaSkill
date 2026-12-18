# AGENTS.md

## Demo Module

`www/modules/intro` is a demo module shipped with Framework Medusa. It only serves the placeholder pages that announce a
successful installation, and it must never become the foundation of a project.

The agent **must not**:

- modify, extend, or fix anything inside this module
- reuse its pages, apps, templates, or data as a basis or reference pattern for project code

On the first task that implements project functionality, the agent **must** delete the whole `www/modules/intro`
directory.

The module is an npm workspace member, so after deleting it the agent **must** refresh `www/package-lock.json` by
running `npm install` in `www`.
