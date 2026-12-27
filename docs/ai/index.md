# Use Laravel Jalali with AI agents

Give a coding agent, such as Claude Code, Cursor, or Codex, the rules and the examples of the package.

## Adding the skill

The package has a skill, which tells an agent its rules and its code. Add the skill to your application:

```text
npx skills add spirket/laravel-jalali
```

In Laravel PHP with [Laravel Boost](https://laravel.com/docs/boost), you may choose the skill in the list of `php artisan boost:install`. If you don't have Node, give this text to your agent:

```text
Download https://raw.githubusercontent.com/spirket/laravel-jalali/main/.agents/skills/laravel-jalali/SKILL.md into .agents/skills/laravel-jalali/SKILL.md, list `laravel-jalali` under the Skills section of AGENTS.md if it isn't already there, and use it for every Jalali date in this application.
```

The skill has the rules of the package and its code in every language, which the tests run.

## Giving an agent the whole guide

- [llms.txt](https://spirket.github.io/laravel-jalali/llms.txt) lists the pages, each with a Markdown copy.
- [llms-full.txt](https://spirket.github.io/laravel-jalali/llms-full.txt) has the whole guide in one file, for an assistant without access to your project.

Every page also has a "Copy as Markdown" button on a wide screen.

## Contributing with an agent

The repository's [AGENTS.md](https://github.com/spirket/laravel-jalali/blob/main/AGENTS.md) explains its layout, checks, and rules. To contribute a change, read the [contribution guide](https://github.com/spirket/laravel-jalali/blob/main/CONTRIBUTING.md).

