import { Goal, Match, Player, Team } from '../types';
import { query, run } from './db';

function rows<T>(result: ReturnType<typeof query> extends Promise<infer U> ? U : never): T[] {
  if (!result.length) return [];
  const [first] = result;
  return first.values.map((row) => {
    const item: Record<string, string | number> = {};
    first.columns.forEach((column, index) => {
      item[column] = row[index] as string | number;
    });
    return item as T;
  });
}

export async function addTeam(name: string, players: string[]): Promise<void> {
  await run('INSERT INTO teams (name) VALUES (?);', [name.trim()]);
  const teamsResult = await query('SELECT id FROM teams WHERE name = ?;', [name.trim()]);
  const teamId = rows<{ id: number }>(teamsResult)[0]?.id;

  if (!teamId) return;
  for (const player of players.filter(Boolean)) {
    await run('INSERT INTO players (team_id, name) VALUES (?, ?);', [teamId, player.trim()]);
  }
}

export async function getTeams(): Promise<Team[]> {
  const result = await query('SELECT id, name FROM teams ORDER BY name;');
  return rows<Team>(result);
}

export async function getPlayers(): Promise<Player[]> {
  const result = await query('SELECT id, team_id as teamId, name FROM players ORDER BY name;');
  return rows<Player>(result);
}

export async function scheduleRoundRobin(startDate: string): Promise<void> {
  const teams = await getTeams();
  if (teams.length < 2) return;

  const scheduleDate = new Date(startDate);
  for (let i = 0; i < teams.length; i += 1) {
    for (let j = i + 1; j < teams.length; j += 1) {
      await run(
        `INSERT INTO matches (home_team_id, away_team_id, match_date, played)
         VALUES (?, ?, ?, 0);`,
        [teams[i].id, teams[j].id, scheduleDate.toISOString()]
      );
      scheduleDate.setDate(scheduleDate.getDate() + 1);
    }
  }
}

export async function getMatches(): Promise<Match[]> {
  const result = await query(`
    SELECT
      id,
      home_team_id as homeTeamId,
      away_team_id as awayTeamId,
      match_date as matchDate,
      home_goals as homeGoals,
      away_goals as awayGoals,
      played
    FROM matches
    ORDER BY match_date;
  `);

  return rows<Match>(result).map((match) => ({ ...match, played: Boolean(Number(match.played)) }));
}

export async function markMatchPlayed(matchId: number, homeGoals: number, awayGoals: number): Promise<void> {
  await run(
    `UPDATE matches
     SET home_goals = ?, away_goals = ?, played = 1
     WHERE id = ?;`,
    [homeGoals, awayGoals, matchId]
  );
}

export async function addGoal(matchId: number, playerId: number, teamId: number, minute: number): Promise<void> {
  await run('INSERT INTO goals (match_id, player_id, team_id, minute) VALUES (?, ?, ?, ?);', [
    matchId,
    playerId,
    teamId,
    minute
  ]);
}

export async function getGoals(): Promise<Goal[]> {
  const result = await query(
    'SELECT id, match_id as matchId, player_id as playerId, team_id as teamId, minute FROM goals ORDER BY minute;'
  );
  return rows<Goal>(result);
}
