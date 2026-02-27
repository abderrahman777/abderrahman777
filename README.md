# Offline Football Tournament App (React + SQLite)

This project is an **offline-first app** for your 5-team football tournament.

## What it does
- Add teams and 5 players per team.
- Auto-generate a round-robin fixture list.
- Record played games.
- Calculate standings using:
  - Win = 3 points
  - Draw = 1 point
  - Loss = 0 points
- See future games and already played games.
- Track top scorers from a goal log.

## Stack
- React + TypeScript (UI)
- SQLite engine in app via `sql.js`
- Local persistence on device/browser storage

> You asked for Laravel + React + Capacitor. Because you need **no server and offline mode**, this implementation keeps all logic/data inside the app. You can still wrap this React app with Capacitor later on your own machine.

## Run locally
```bash
npm install
npm run dev
```

## Build
```bash
npm run build
npm run preview
```

## Suggested upgrades
- Home/away double round-robin option.
- Fair play cards ranking.
- Match event timeline.
- Export/import backup JSON.
