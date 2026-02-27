import { FormEvent, useEffect, useMemo, useState } from 'react';
import { addGoal, addTeam, getGoals, getMatches, getPlayers, getTeams, markMatchPlayed, scheduleRoundRobin } from './lib/repository';
import { buildStandings, topScorers } from './lib/stats';
import { Goal, Match, Player, Team } from './types';
import './styles.css';

const DEFAULT_PLAYERS = ['', '', '', '', ''];

function App() {
  const [teams, setTeams] = useState<Team[]>([]);
  const [players, setPlayers] = useState<Player[]>([]);
  const [matches, setMatches] = useState<Match[]>([]);
  const [goals, setGoals] = useState<Goal[]>([]);

  const [teamName, setTeamName] = useState('');
  const [teamPlayers, setTeamPlayers] = useState(DEFAULT_PLAYERS);
  const [scheduleDate, setScheduleDate] = useState(new Date().toISOString().slice(0, 10));

  const [selectedMatchId, setSelectedMatchId] = useState<number | null>(null);
  const [homeGoals, setHomeGoals] = useState(0);
  const [awayGoals, setAwayGoals] = useState(0);

  const [goalMatchId, setGoalMatchId] = useState<number | null>(null);
  const [goalPlayerId, setGoalPlayerId] = useState<number | null>(null);
  const [goalTeamId, setGoalTeamId] = useState<number | null>(null);
  const [minute, setMinute] = useState(1);

  const teamsById = useMemo(() => new Map(teams.map((team) => [team.id, team])), [teams]);
  const standings = useMemo(() => buildStandings(teams, matches), [teams, matches]);
  const scorers = useMemo(() => topScorers(goals, players), [goals, players]);

  const playedMatches = matches.filter((match) => match.played);
  const futureMatches = matches.filter((match) => !match.played);

  const loadData = async () => {
    const [loadedTeams, loadedPlayers, loadedMatches, loadedGoals] = await Promise.all([
      getTeams(),
      getPlayers(),
      getMatches(),
      getGoals()
    ]);
    setTeams(loadedTeams);
    setPlayers(loadedPlayers);
    setMatches(loadedMatches);
    setGoals(loadedGoals);
  };

  useEffect(() => {
    loadData();
  }, []);

  const onCreateTeam = async (event: FormEvent) => {
    event.preventDefault();
    if (!teamName.trim()) return;
    await addTeam(teamName, teamPlayers);
    setTeamName('');
    setTeamPlayers(DEFAULT_PLAYERS);
    await loadData();
  };

  const onGenerateMatches = async () => {
    await scheduleRoundRobin(scheduleDate);
    await loadData();
  };

  const onSaveResult = async (event: FormEvent) => {
    event.preventDefault();
    if (!selectedMatchId) return;
    await markMatchPlayed(selectedMatchId, homeGoals, awayGoals);
    setSelectedMatchId(null);
    setHomeGoals(0);
    setAwayGoals(0);
    await loadData();
  };

  const onAddGoal = async (event: FormEvent) => {
    event.preventDefault();
    if (!goalMatchId || !goalPlayerId || !goalTeamId) return;
    await addGoal(goalMatchId, goalPlayerId, goalTeamId, minute);
    setMinute(1);
    await loadData();
  };

  return (
    <main className="container">
      <h1>⚽ Tournament Tracker</h1>

      <section>
        <h2>Add team (5 players)</h2>
        <form onSubmit={onCreateTeam} className="card">
          <input value={teamName} onChange={(event) => setTeamName(event.target.value)} placeholder="Team name" required />
          {teamPlayers.map((player, index) => (
            <input
              key={index}
              value={player}
              onChange={(event) => {
                const copy = [...teamPlayers];
                copy[index] = event.target.value;
                setTeamPlayers(copy);
              }}
              placeholder={`Player ${index + 1}`}
              required
            />
          ))}
          <button type="submit">Add team</button>
        </form>
      </section>

      <section>
        <h2>Generate future games</h2>
        <div className="card inline">
          <input type="date" value={scheduleDate} onChange={(event) => setScheduleDate(event.target.value)} />
          <button onClick={onGenerateMatches}>Generate round-robin fixtures</button>
        </div>
      </section>

      <section>
        <h2>Standings (Win=3, Draw=1, Lose=0)</h2>
        <table>
          <thead>
            <tr>
              <th>#</th><th>Team</th><th>P</th><th>W</th><th>D</th><th>L</th><th>GF</th><th>GA</th><th>GD</th><th>Pts</th>
            </tr>
          </thead>
          <tbody>
            {standings.map((row, index) => (
              <tr key={row.teamId}>
                <td>{index + 1}</td>
                <td>{row.teamName}</td>
                <td>{row.played}</td>
                <td>{row.wins}</td>
                <td>{row.draws}</td>
                <td>{row.losses}</td>
                <td>{row.goalsFor}</td>
                <td>{row.goalsAgainst}</td>
                <td>{row.goalDiff}</td>
                <td><strong>{row.points}</strong></td>
              </tr>
            ))}
          </tbody>
        </table>
      </section>

      <section>
        <h2>Add played result</h2>
        <form onSubmit={onSaveResult} className="card inline">
          <select value={selectedMatchId ?? ''} onChange={(event) => setSelectedMatchId(Number(event.target.value))} required>
            <option value="">Select match</option>
            {futureMatches.map((match) => (
              <option key={match.id} value={match.id}>
                {teamsById.get(match.homeTeamId)?.name} vs {teamsById.get(match.awayTeamId)?.name}
              </option>
            ))}
          </select>
          <input type="number" min={0} value={homeGoals} onChange={(event) => setHomeGoals(Number(event.target.value))} />
          <input type="number" min={0} value={awayGoals} onChange={(event) => setAwayGoals(Number(event.target.value))} />
          <button type="submit">Save result</button>
        </form>
      </section>

      <section>
        <h2>Goal log (top scorer support)</h2>
        <form onSubmit={onAddGoal} className="card inline">
          <select value={goalMatchId ?? ''} onChange={(event) => setGoalMatchId(Number(event.target.value))} required>
            <option value="">Match</option>
            {playedMatches.map((match) => (
              <option key={match.id} value={match.id}>
                {teamsById.get(match.homeTeamId)?.name} vs {teamsById.get(match.awayTeamId)?.name}
              </option>
            ))}
          </select>
          <select value={goalPlayerId ?? ''} onChange={(event) => setGoalPlayerId(Number(event.target.value))} required>
            <option value="">Player</option>
            {players.map((player) => (
              <option key={player.id} value={player.id}>{player.name}</option>
            ))}
          </select>
          <select value={goalTeamId ?? ''} onChange={(event) => setGoalTeamId(Number(event.target.value))} required>
            <option value="">Team</option>
            {teams.map((team) => (
              <option key={team.id} value={team.id}>{team.name}</option>
            ))}
          </select>
          <input type="number" min={1} max={120} value={minute} onChange={(event) => setMinute(Number(event.target.value))} />
          <button type="submit">Add goal</button>
        </form>

        <ul>
          {scorers.map((scorer) => (
            <li key={scorer.playerId}>{scorer.name}: {scorer.goals} goals</li>
          ))}
        </ul>
      </section>

      <section>
        <h2>Future games</h2>
        <ul>
          {futureMatches.map((match) => (
            <li key={match.id}>
              {teamsById.get(match.homeTeamId)?.name} vs {teamsById.get(match.awayTeamId)?.name} - {new Date(match.matchDate).toLocaleDateString()}
            </li>
          ))}
        </ul>
      </section>

      <section>
        <h2>Played games</h2>
        <ul>
          {playedMatches.map((match) => (
            <li key={match.id}>
              {teamsById.get(match.homeTeamId)?.name} {match.homeGoals} - {match.awayGoals} {teamsById.get(match.awayTeamId)?.name}
            </li>
          ))}
        </ul>
      </section>
    </main>
  );
}

export default App;
