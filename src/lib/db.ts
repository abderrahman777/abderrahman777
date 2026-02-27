import initSqlJs, { Database, QueryExecResult, SqlJsStatic } from 'sql.js';

const DB_KEY = 'tournament_db';
let SQL: SqlJsStatic | null = null;
let db: Database | null = null;

async function getSql(): Promise<SqlJsStatic> {
  if (!SQL) {
    SQL = await initSqlJs({
      locateFile: (file) => `https://sql.js.org/dist/${file}`
    });
  }
  return SQL;
}

function toBase64(bytes: Uint8Array): string {
  return btoa(String.fromCharCode(...bytes));
}

function fromBase64(base64: string): Uint8Array {
  const chars = atob(base64);
  return Uint8Array.from(chars, (char) => char.charCodeAt(0));
}

export async function initDb(): Promise<void> {
  if (db) {
    return;
  }

  const sql = await getSql();
  const saved = localStorage.getItem(DB_KEY);
  db = saved ? new sql.Database(fromBase64(saved)) : new sql.Database();

  db.exec(`
    CREATE TABLE IF NOT EXISTS teams (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL UNIQUE
    );

    CREATE TABLE IF NOT EXISTS players (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      team_id INTEGER NOT NULL,
      name TEXT NOT NULL,
      FOREIGN KEY(team_id) REFERENCES teams(id)
    );

    CREATE TABLE IF NOT EXISTS matches (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      home_team_id INTEGER NOT NULL,
      away_team_id INTEGER NOT NULL,
      match_date TEXT NOT NULL,
      home_goals INTEGER NOT NULL DEFAULT 0,
      away_goals INTEGER NOT NULL DEFAULT 0,
      played INTEGER NOT NULL DEFAULT 0,
      FOREIGN KEY(home_team_id) REFERENCES teams(id),
      FOREIGN KEY(away_team_id) REFERENCES teams(id)
    );

    CREATE TABLE IF NOT EXISTS goals (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      match_id INTEGER NOT NULL,
      player_id INTEGER NOT NULL,
      team_id INTEGER NOT NULL,
      minute INTEGER NOT NULL DEFAULT 0,
      FOREIGN KEY(match_id) REFERENCES matches(id),
      FOREIGN KEY(player_id) REFERENCES players(id),
      FOREIGN KEY(team_id) REFERENCES teams(id)
    );
  `);

  await persistDb();
}

export async function persistDb(): Promise<void> {
  if (!db) return;
  const data = db.export();
  localStorage.setItem(DB_KEY, toBase64(data));
}

export async function run(sql: string, params: (string | number | null)[] = []): Promise<void> {
  await initDb();
  db!.run(sql, params);
  await persistDb();
}

export async function query(sql: string, params: (string | number | null)[] = []): Promise<QueryExecResult[]> {
  await initDb();
  return db!.exec(sql, params);
}
