# AGENTS.md

## System Module

`www/modules/marketplace` is a system module of Framework Medusa. It ships with the framework and is maintained by it,
so it must stay unchanged in projects.

The agent **must not**:

- create, modify, rename, move, or delete any file or directory inside this module
- change its routes, config, constants, language files, or frontend assets
- extend it with project-specific behaviour

The agent **may** read files in this module when the current task needs them as context.
