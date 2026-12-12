import { useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

type PuzzleType = 'A' | 'B' | 'C';

type Statistics = {
    correct: number;
    active: number;
    unanswered: number;
};

type AnswerPair = {
    position: number;
    instrument: string;
};

type HostSession = {
    id: number;
    code: string;
    status: 'waiting' | 'playing' | 'finished';
    phase: 'question' | 'revealed';
    puzzleCount: number;
    canStart: boolean;
    canForce: boolean;
    currentPuzzle: {
        position: number;
        type: PuzzleType;
        question: string;
    } | null;
    correctAnswer: string | null;
    correctPairs: AnswerPair[] | null;
    statistics: Statistics | null;
    audioUrl: string | null;
};

type HostPlayer = {
    id: number;
    name: string;
    deleteUrl: string;
    hasAnswered: boolean;
};

type Props = {
    session: HostSession;
    players: HostPlayer[];
    startUrl: string;
    revealUrl: string;
    nextUrl: string;
};

export default function HostShow({
    session,
    players,
    startUrl,
    revealUrl,
    nextUrl,
}: Props) {
    const { errors } = usePage().props;
    const [playerToRemove, setPlayerToRemove] = useState<HostPlayer | null>(
        null,
    );

    const isWaiting = session.status === 'waiting';
    const isPlaying = session.status === 'playing';
    const isRevealed = isPlaying && session.phase === 'revealed';

    const startGame = () => {
        router.post(startUrl, {}, { preserveScroll: true });
    };

    const forceReveal = () => {
        router.post(revealUrl, {}, { preserveScroll: true });
    };

    const nextPuzzle = () => {
        router.post(nextUrl, {}, { preserveScroll: true });
    };

    const removePlayer = () => {
        if (playerToRemove === null) {
            return;
        }

        router.delete(playerToRemove.deleteUrl, {
            preserveScroll: true,
            onFinish: () => setPlayerToRemove(null),
        });
    };

    const playAudio = () => {
        if (session.audioUrl === null) {
            return;
        }

        // Elke klik start een nieuw fragment, zodat opnieuw afspelen werkt.
        const audio = new Audio(session.audioUrl);
        void audio.play().catch(() => undefined);
    };

    return (
        <>
            <Head title={`Sessie ${session.code}`} />
            <div className="min-h-screen bg-background px-6 py-10 text-foreground">
                <main className="mx-auto w-full max-w-4xl space-y-8">
                    <header className="space-y-2 text-center">
                        <p className="text-lg text-muted-foreground">
                            Sessiecode
                        </p>
                        <p className="font-mono text-6xl font-bold tracking-[0.2em] break-all sm:text-7xl">
                            {session.code}
                        </p>
                        <p className="text-xl">
                            Deel deze code met de klas. Spelers vullen hem in op
                            het startscherm.
                        </p>
                    </header>

                    <section
                        aria-labelledby="status-heading"
                        className="space-y-4 rounded-xl border bg-card p-6"
                    >
                        <div className="flex flex-wrap items-center justify-between gap-3">
                            <h1
                                id="status-heading"
                                className="text-3xl font-bold"
                            >
                                {isWaiting
                                    ? 'Wachten op spelers'
                                    : isPlaying
                                      ? 'Het spel is bezig'
                                      : 'Het spel is klaar'}
                            </h1>
                            <p className="text-xl font-semibold">
                                {players.length}{' '}
                                {players.length === 1 ? 'speler' : 'spelers'}
                            </p>
                        </div>

                        {isWaiting ? (
                            <div className="space-y-3">
                                {session.canStart ? (
                                    <Button
                                        className="h-16 w-full text-2xl"
                                        onClick={startGame}
                                    >
                                        Start spel
                                    </Button>
                                ) : (
                                    <div className="rounded-lg border bg-muted/40 p-4 text-lg">
                                        <p className="font-semibold">
                                            Je kunt nog niet starten.
                                        </p>
                                        <p>
                                            {players.length === 0
                                                ? 'Er is nog niemand. Deel de code met de klas.'
                                                : 'Deze puzzelset heeft nog geen puzzels.'}
                                        </p>
                                    </div>
                                )}

                                {errors.start ? (
                                    <p
                                        role="alert"
                                        className="text-lg font-semibold text-destructive"
                                    >
                                        {errors.start}
                                    </p>
                                ) : null}
                            </div>
                        ) : null}

                        {isPlaying && !isRevealed ? (
                            <div className="space-y-4">
                                <p className="text-lg text-muted-foreground">
                                    Alle spelers zien dezelfde vraag. Het spel
                                    gaat verder zodra iedereen heeft geantwoord.
                                </p>

                                {session.currentPuzzle ? (
                                    <div className="rounded-lg border p-4">
                                        <p className="text-lg text-muted-foreground">
                                            Vraag{' '}
                                            {session.currentPuzzle.position} van{' '}
                                            {session.puzzleCount}
                                        </p>
                                        <p className="text-2xl font-semibold">
                                            {session.currentPuzzle.question}
                                        </p>
                                    </div>
                                ) : null}

                                {session.audioUrl ? (
                                    <Button
                                        className="h-16 w-full text-2xl"
                                        onClick={playAudio}
                                    >
                                        Speel geluid
                                    </Button>
                                ) : null}

                                {session.canForce ? (
                                    <div className="space-y-2 rounded-lg border border-dashed p-4">
                                        <p className="text-lg font-semibold">
                                            Nog niet iedereen heeft geantwoord.
                                        </p>
                                        <p className="text-lg">
                                            Je kunt toch naar de onthulling
                                            gaan. Wie niet antwoordde, telt als
                                            niet goed.
                                        </p>
                                        <Button
                                            variant="outline"
                                            className="h-14 w-full text-xl"
                                            onClick={forceReveal}
                                        >
                                            Doorgaan
                                        </Button>
                                    </div>
                                ) : (
                                    <p className="text-lg text-muted-foreground">
                                        Iedereen heeft geantwoord.
                                    </p>
                                )}
                            </div>
                        ) : null}

                        {isRevealed ? (
                            <div className="space-y-4">
                                <p className="text-lg font-semibold text-muted-foreground">
                                    Onthulling
                                </p>

                                <div className="rounded-lg border p-5 text-center">
                                    <p className="text-xl">
                                        Het juiste antwoord
                                    </p>
                                    {session.correctPairs !== null &&
                                    session.correctPairs.length > 0 ? (
                                        <ul className="mx-auto mt-2 w-fit space-y-1 text-left text-2xl">
                                            {session.correctPairs.map(
                                                (pair) => (
                                                    <li key={pair.position}>
                                                        Fragment {pair.position}
                                                        :{' '}
                                                        <span className="font-bold">
                                                            {pair.instrument}
                                                        </span>
                                                    </li>
                                                ),
                                            )}
                                        </ul>
                                    ) : (
                                        <p className="text-4xl font-bold">
                                            {session.correctAnswer ??
                                                'onbekend'}
                                        </p>
                                    )}
                                </div>

                                {session.statistics ? (
                                    <div
                                        className="space-y-2 rounded-lg border bg-muted/30 p-5"
                                        aria-live="polite"
                                    >
                                        <p className="text-2xl font-semibold">
                                            {session.statistics.correct} van{' '}
                                            {session.statistics.active} spelers
                                            hadden het goed.
                                        </p>
                                        {session.statistics.unanswered > 0 ? (
                                            <p className="text-lg">
                                                {session.statistics.unanswered}{' '}
                                                {session.statistics
                                                    .unanswered === 1
                                                    ? 'speler heeft'
                                                    : 'spelers hebben'}{' '}
                                                niet geantwoord en tellen als
                                                niet goed.
                                            </p>
                                        ) : null}
                                    </div>
                                ) : null}

                                <Button
                                    className="h-16 w-full text-2xl"
                                    onClick={nextPuzzle}
                                >
                                    Volgende
                                </Button>
                            </div>
                        ) : null}
                    </section>

                    <section
                        aria-labelledby="players-heading"
                        className="space-y-3"
                    >
                        <div className="flex flex-wrap items-center justify-between gap-3">
                            <h2
                                id="players-heading"
                                className="text-2xl font-semibold"
                            >
                                Spelers
                            </h2>
                            <Button
                                variant="outline"
                                className="h-12 text-lg"
                                onClick={() =>
                                    router.reload({
                                        only: ['session', 'players'],
                                    })
                                }
                            >
                                Vernieuwen
                            </Button>
                        </div>

                        <p className="text-lg text-muted-foreground">
                            Nieuwe spelers en antwoorden zie je na
                            &quot;Vernieuwen&quot;.
                        </p>

                        {players.length === 0 ? (
                            <p className="rounded-xl border bg-card p-6 text-xl">
                                Nog niemand. Laat spelers de code invullen.
                            </p>
                        ) : (
                            <ul
                                aria-label="Spelers in deze sessie"
                                className="grid max-h-[30rem] gap-3 overflow-y-auto sm:grid-cols-2 lg:grid-cols-3"
                            >
                                {players.map((player) => (
                                    <li
                                        key={player.id}
                                        className="flex items-center justify-between gap-3 rounded-lg border bg-card p-3"
                                    >
                                        <span className="min-w-0">
                                            <span className="block truncate text-xl">
                                                {player.name}
                                            </span>
                                            {isPlaying ? (
                                                <span className="block text-lg text-muted-foreground">
                                                    {player.hasAnswered
                                                        ? 'Heeft geantwoord'
                                                        : 'Wacht nog'}
                                                </span>
                                            ) : null}
                                        </span>
                                        <Button
                                            variant="outline"
                                            className="h-12 shrink-0 text-lg"
                                            onClick={() =>
                                                setPlayerToRemove(player)
                                            }
                                            aria-label={`Verwijder ${player.name}`}
                                        >
                                            Verwijder
                                        </Button>
                                    </li>
                                ))}
                            </ul>
                        )}
                    </section>

                    <div className="text-center">
                        <a
                            href="/"
                            className="text-lg underline underline-offset-4"
                        >
                            Terug naar het begin
                        </a>
                    </div>
                </main>
            </div>

            <Dialog
                open={playerToRemove !== null}
                onOpenChange={(open) => {
                    if (!open) {
                        setPlayerToRemove(null);
                    }
                }}
            >
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle className="text-2xl">
                            Speler verwijderen?
                        </DialogTitle>
                        <DialogDescription className="text-lg">
                            {playerToRemove
                                ? `${playerToRemove.name} doet daarna niet meer mee.`
                                : ''}
                        </DialogDescription>
                    </DialogHeader>
                    <DialogFooter className="gap-3">
                        <Button
                            variant="outline"
                            className="h-12 text-lg"
                            onClick={() => setPlayerToRemove(null)}
                        >
                            Annuleren
                        </Button>
                        <Button
                            variant="destructive"
                            className="h-12 text-lg"
                            onClick={removePlayer}
                        >
                            Ja, verwijder
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </>
    );
}
