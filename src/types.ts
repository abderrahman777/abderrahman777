export interface Team {
  id: number;
  name: string;
}

export interface Player {
  id: number;
  teamId: number;
  name: string;
}

export interface Match {
  id: number;
  homeTeamId: number;
  awayTeamId: number;
  matchDate: string;
  homeGoals: number;
  awayGoals: number;
  played: boolean;
}

export interface Goal {
  id: number;
  matchId: number;
  playerId: number;
  teamId: number;
  minute: number;
}

export interface StandingsRow {
  teamId: number;
  teamName: string;
  played: number;
  wins: number;
  draws: number;
  losses: number;
  goalsFor: number;
  goalsAgainst: number;
  goalDiff: number;
  points: number;
}
