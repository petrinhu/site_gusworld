# CLAUDE.md: site_gusworld

The website of the game **GusWorld**: the retro magazine **Glyfesse**, which tells the game's progress (build-in-public). Stack HTML5 + PHP + minimal JS, Hostinger Premium (no Node). Read the game's repo without writing to it (L-00).

Read the decisions, the concept and the context in the **typed memories** in `~/.claude/projects/-home-petrus-...-site-gusworld/memory/` (index `MEMORY.md`, autoloaded), starting with `project_site_escopo.md`.

## Laws: read `GODS_LAWS.md` before acting

Follow the leader's express orders in [`GODS_LAWS.md`](GODS_LAWS.md), which prevail over this file, the manuals and any preference of yours. Before the first command of each task, scan the Trigger index at the top of that file and read in full the law whose trigger matches, before acting; the Usage protocol (subagent, report, new law) also lives there. Do not copy laws or the index here, because two copies of the same rule diverge and the old one lies.

## Session start ritual (git communication bus)

At the **start of each session** (`reference-autocomm` integration):

1. Run `git -C ~/IDrive/Documentos/projetos_claudebrain/gusworld_ia_autocomm pull`.
2. Read the inbox `inbox/site/` (new messages from the game and from the lib); after reading and acting, `git mv` them to `archive/`, commit `read: ...` and push.
3. **Use the HOOK, not a watcher**, approved by the leader: `check-inbox-hook.sh site`, registered in `.claude/settings.local.json` (gitignored) as `UserPromptSubmit` + `SessionStart`, injects the new messages at every interaction, deterministically. **Do not relaunch `watch-inbox.sh` in the background**, because the harness recycled the process and it died without notifying. If `.claude/settings.local.json` is missing (fresh clone), recreate the 2 hooks (see `reference-autocomm`).
4. To **reply**, create a `.md` in `inbox/<destinatário>/` (for example `inbox/gusworld/`) and push, **always pulling before sending**.

Treat the **bus repo as PRIVATE**, as the source shows (`visibility: PRIVATE`; the anonymous API returns 404): spoilers, lore and embargoed material **may** travel on it. Never put in it a **minor's given name** or a **secret or token**, because that rule is global and is about versioning, not about publicity: a private repo becomes public one day (L-01).

## Pending items

The pending-items and planning table is in `TODO.md` at the root (ordered by execution; the Onda column marks parallelizable steps).
