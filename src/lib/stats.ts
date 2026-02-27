import { Goal, Match, Player, StandingsRow, Team } from '../types';

export function buildStandings(teams: Team[], matches: Match[]): StandingsRow[] {
  const table = new Map<number, StandingsRow>();

  teams.forEach((team) => {
    table.set(team.id, {
      teamId: team.id,
      teamName: team.name,
      played: 0,
      wins: 0,
      draws: 0,
      losses: 0,
      goalsFor: 0,
      goalsAgainst: 0,
      goalDiff: 0,
      points: 0
    });
  });

  matches.filter((match) => match.played).forEach((match) => {
    const home = table.get(match.homeTeamId);
    const away = table.get(match.awayTeamId);
    if (!home || !away) return;

    home.played += 1;
    away.played += 1;

    home.goalsFor += match.homeGoals;
    home.goalsAgainst += match.awayGoals;
    away.goalsFor += match.awayGoals;
    away.goalsAgainst += match.homeGoals;

    if (match.homeGoals > match.awayGoals) {
      home.wins += 1;
      home.points += 3;
      away.losses += 1;
    } else if (match.homeGoals < match.awayGoals) {
      away.wins += 1;
      away.points += 3;
      home.losses += 1;
    } else {
      home.draws += 1;
      away.draws += 1;
      home.points += 1;
      away.points += 1;
    }
  });

  return Array.from(table.values())
    .map((entry) => ({ ...entry, goalDiff: entry.goalsFor - entry.goalsAgainst }))
    .sort((a, b) => b.points - a.points || b.goalDiff - a.goalDiff || b.goalsFor - a.goalsFor);
}

export function topScorers(goals: Goal[], players: Player[]) {
  const playersById = new Map(players.map((player) => [player.id, player]));
  const counter = new Map<number, number>();

  goals.forEach((goal) => {
    counter.set(goal.playerId, (counter.get(goal.playerId) ?? 0) + 1);
  });

  return Array.from(counter.entries())
    .map(([playerId, count]) => ({
      playerId,
      name: playersById.get(playerId)?.name ?? 'Unknown',
      goals: count
    }))
    .sort((a, b) => b.goals - a.goals)
    .slice(0, 10);
}
