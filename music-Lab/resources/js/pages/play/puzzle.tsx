import { useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { Check, LoaderCircle, Play } from 'lucide-react';
import { Button } from '@/components/ui/button';

type PuzzleOption = {
    id: number;
    label: string;
};

type PuzzleFragment = {
    id: number;
    position: number;
    audioUrl: string;
};

type Puzzle = {
    type: 'A' | 'B' | 'C';
    question: string;
    options: PuzzleOption[];
    fragments?: PuzzleFragment[];
};

type Props = {
    playerName: string;
    sessionCode: string;
    answerUrl: string;
    puzzle: Puzzle;
};

export default function PlayPuzzle({
    playerName,
    sessionCode,
    answerUrl,
    puzzle,
}: Props) {
    const { errors } = usePage().props;

    return (
        <>
            <Head title="Puzzel" />
            <div className="flex min-h-screen flex-col items-center justify-center bg-background px-6 py-10 text-foreground">
                <main className="w-full max-w-5xl space-y-6">
                    <header className="space-y-1 text-center">
                        <p className="text-lg text-muted-foreground">
                            Sessie {sessionCode} · {playerName}
                        </p>
                        <h1 className="text-3xl font-bold sm:text-4xl">
                            {puzzle.type === 'B'
                                ? 'Welke soort is dit?'
                                : puzzle.question}
                        </h1>
                    </header>

                    {puzzle.type === 'A' ? (
                        <TypeAPuzzle puzzle={puzzle} answerUrl={answerUrl} />
                    ) : null}

                    {puzzle.type === 'B' ? (
                        <TypeBPuzzle puzzle={puzzle} answerUrl={answerUrl} />
                    ) : null}

                    {puzzle.type === 'C' ? (
                        <TypeCPuzzle puzzle={puzzle} answerUrl={answerUrl} />
                    ) : null}

                    {errors.answer ? (
                        <p
                            role="alert"
                            className="text-center text-lg font-semibold text-destructive"
                        >
                            {errors.answer}
                        </p>
                    ) : null}
                </main>
            </div>
        </>
    );
}

type PuzzleProps = {
    puzzle: Puzzle;
    answerUrl: string;
};

/**
 * Type A: één klik op een instrument is direct het antwoord (DEC-009).
 */
function TypeAPuzzle({ puzzle, answerUrl }: PuzzleProps) {
    const [sending, setSending] = useState(false);

    const choose = (optionId: number) => {
        if (sending) {
            return;
        }

        setSending(true);

        router.post(
            answerUrl,
            { answer: { option_id: optionId } },
            {
                preserveScroll: true,
                onFinish: () => setSending(false),
            },
        );
    };

    return (
        <section
            aria-labelledby="puzzle-instruction"
            className="space-y-6 rounded-2xl border bg-card p-6 sm:p-8"
        >
            <div className="space-y-2 text-center">
                <p
                    id="puzzle-instruction"
                    className="text-xl font-semibold sm:text-2xl"
                >
                    Klik op het instrument dat je hoort.
                </p>
                <p className="text-lg text-muted-foreground">
                    De leerkracht speelt het geluid af.
                </p>
            </div>

            <div className="grid gap-4 sm:grid-cols-3">
                {puzzle.options.map((option) => (
                    <button
                        key={option.id}
                        type="button"
                        onClick={() => choose(option.id)}
                        disabled={sending}
                        aria-busy={sending}
                        className="flex min-h-40 items-center justify-center rounded-2xl border-2 border-border bg-background px-4 py-6 text-3xl font-semibold transition-colors hover:bg-accent focus-visible:ring-4 focus-visible:ring-ring focus-visible:outline-none disabled:cursor-wait disabled:opacity-70"
                    >
                        {option.label}
                    </button>
                ))}
            </div>

            {sending ? (
                <p
                    className="flex items-center justify-center gap-3 text-lg"
                    aria-live="polite"
                >
                    <LoaderCircle
                        className="size-6 animate-spin"
                        aria-hidden="true"
                    />
                    Je antwoord wordt verstuurd.
                </p>
            ) : (
                <p className="text-center text-lg text-muted-foreground">
                    Let op: je kunt maar één antwoord geven.
                </p>
            )}
        </section>
    );
}

/**
 * Type B: sleep het instrument naar een soortvak of tik het vak aan.
 * Pas met "Klaar" gaat het antwoord weg (DEC-009).
 */
function TypeBPuzzle({ puzzle, answerUrl }: PuzzleProps) {
    const [selectedId, setSelectedId] = useState<number | null>(null);
    const [sending, setSending] = useState(false);

    const choose = (optionId: number) => {
        setSelectedId(optionId);
    };

    const submit = () => {
        if (selectedId === null || sending) {
            return;
        }

        setSending(true);

        router.post(
            answerUrl,
            { answer: { option_id: selectedId } },
            {
                preserveScroll: true,
                onFinish: () => setSending(false),
            },
        );
    };

    return (
        <section
            aria-labelledby="puzzle-instruction"
            className="space-y-6 rounded-2xl border bg-card p-6 sm:p-8"
        >
            <div className="space-y-2 text-center">
                <p
                    id="puzzle-instruction"
                    className="text-xl font-semibold sm:text-2xl"
                >
                    Sleep het instrument naar de juiste soort. Tikken kan ook.
                </p>
                <p className="text-lg text-muted-foreground">
                    Kies één vak. Daarna kun je op Klaar drukken.
                </p>
            </div>

            <div
                draggable
                className="mx-auto flex min-h-32 w-full max-w-md cursor-grab flex-col items-center justify-center rounded-2xl border-2 border-dashed border-border bg-background px-6 py-5 active:cursor-grabbing"
            >
                <span className="text-lg text-muted-foreground">
                    Instrument
                </span>
                <span className="text-4xl font-bold">{puzzle.question}</span>
            </div>

            <div className="grid gap-4 sm:grid-cols-3">
                {puzzle.options.map((option) => {
                    const selected = selectedId === option.id;

                    return (
                        <button
                            key={option.id}
                            type="button"
                            onClick={() => choose(option.id)}
                            onDragOver={(event) => event.preventDefault()}
                            onDrop={(event) => {
                                event.preventDefault();
                                choose(option.id);
                            }}
                            aria-pressed={selected}
                            className={`flex min-h-32 flex-col items-center justify-center gap-2 rounded-2xl border-2 px-4 py-5 text-2xl font-semibold transition-colors focus-visible:ring-4 focus-visible:ring-ring focus-visible:outline-none ${
                                selected
                                    ? 'border-primary bg-accent'
                                    : 'border-border bg-background hover:bg-accent'
                            }`}
                        >
                            {option.label}
                            {selected ? (
                                <span className="flex items-center gap-2 text-lg font-normal">
                                    <Check
                                        className="size-6"
                                        aria-hidden="true"
                                    />
                                    Gekozen
                                </span>
                            ) : null}
                        </button>
                    );
                })}
            </div>

            <div className="flex flex-col items-center gap-3">
                <Button
                    className="h-16 w-full max-w-md text-2xl"
                    onClick={submit}
                    disabled={selectedId === null || sending}
                >
                    {sending ? 'Bezig…' : 'Klaar'}
                </Button>
                <p className="text-lg text-muted-foreground" aria-live="polite">
                    {selectedId === null
                        ? 'Kies eerst een vak.'
                        : 'Je keuze staat klaar. Druk op Klaar om te versturen.'}
                </p>
            </div>
        </section>
    );
}

/**
 * Type C: koppel vier fragmenten aan vier instrumenten. Pas als alle vier
 * geplaatst zijn, kan de speler op "Klaar" drukken (DEC-007).
 */
function TypeCPuzzle({ puzzle, answerUrl }: PuzzleProps) {
    const fragments = puzzle.fragments ?? [];
    const [assignments, setAssignments] = useState<Record<number, number>>({});
    const [selectedFragmentId, setSelectedFragmentId] = useState<number | null>(
        null,
    );
    const [sending, setSending] = useState(false);

    const instrumentFor = (optionId: number): string | null =>
        puzzle.options.find((option) => option.id === optionId)?.label ?? null;

    const play = (fragment: PuzzleFragment) => {
        const audio = new Audio(fragment.audioUrl);
        void audio.play().catch(() => undefined);
    };

    const assign = (fragmentId: number, optionId: number) => {
        setAssignments((current) => {
            const next: Record<number, number> = {};

            for (const [key, value] of Object.entries(current)) {
                const id = Number(key);

                // Het gekozen fragment verhuist en het doelvak krijgt maar
                // één fragment; de oude bezetting vervalt.
                if (id === fragmentId || value === optionId) {
                    continue;
                }

                next[id] = value;
            }

            next[fragmentId] = optionId;

            return next;
        });

        setSelectedFragmentId(null);
    };

    const unassign = (optionId: number) => {
        setAssignments((current) => {
            const next: Record<number, number> = {};

            for (const [key, value] of Object.entries(current)) {
                if (value === optionId) {
                    continue;
                }

                next[Number(key)] = value;
            }

            return next;
        });
    };

    const submit = () => {
        if (sending || Object.keys(assignments).length !== fragments.length) {
            return;
        }

        setSending(true);

        const pairs = Object.entries(assignments).map(
            ([fragmentId, optionId]) => ({
                fragment_id: Number(fragmentId),
                option_id: optionId,
            }),
        );

        router.post(
            answerUrl,
            { answer: { pairs } },
            {
                preserveScroll: true,
                onFinish: () => setSending(false),
            },
        );
    };

    const assignedCount = Object.keys(assignments).length;
    const allPlaced = fragments.length === 4 && assignedCount === 4;
    const selectedFragment = fragments.find(
        (fragment) => fragment.id === selectedFragmentId,
    );

    return (
        <section
            aria-labelledby="puzzle-instruction"
            className="space-y-6 rounded-2xl border bg-card p-6 sm:p-8"
        >
            <div className="space-y-2 text-center">
                <p
                    id="puzzle-instruction"
                    className="text-xl font-semibold sm:text-2xl"
                >
                    Tik eerst een fragment en dan het instrument. Slepen kan
                    ook.
                </p>
                <p className="text-lg text-muted-foreground">
                    Luister naar elk fragment. Alle vier moeten kloppen.
                </p>
            </div>

            <div className="grid gap-6 lg:grid-cols-2">
                <div className="space-y-3">
                    <h2 className="text-2xl font-semibold">Fragmenten</h2>
                    <ul className="space-y-3">
                        {fragments.map((fragment) => {
                            const selected = selectedFragmentId === fragment.id;
                            const optionId = assignments[fragment.id];
                            const instrument =
                                optionId === undefined
                                    ? null
                                    : instrumentFor(optionId);

                            return (
                                <li
                                    key={fragment.id}
                                    draggable
                                    onDragStart={() =>
                                        setSelectedFragmentId(fragment.id)
                                    }
                                    className={`space-y-2 rounded-xl border-2 p-4 ${
                                        selected
                                            ? 'border-primary bg-accent'
                                            : 'border-border bg-background'
                                    }`}
                                >
                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                        <span className="text-xl font-semibold">
                                            Fragment {fragment.position}
                                        </span>
                                        <div className="flex flex-wrap gap-2">
                                            <Button
                                                type="button"
                                                variant="outline"
                                                className="h-12 text-lg"
                                                onClick={() => play(fragment)}
                                                aria-label={`Beluister fragment ${fragment.position}`}
                                            >
                                                <Play
                                                    className="size-5"
                                                    aria-hidden="true"
                                                />
                                                Beluister
                                            </Button>
                                            <Button
                                                type="button"
                                                variant={
                                                    selected
                                                        ? 'default'
                                                        : 'outline'
                                                }
                                                className="h-12 text-lg"
                                                onClick={() =>
                                                    setSelectedFragmentId(
                                                        fragment.id,
                                                    )
                                                }
                                                aria-pressed={selected}
                                            >
                                                {selected ? 'Gekozen' : 'Kies'}
                                            </Button>
                                        </div>
                                    </div>
                                    <p className="text-lg">
                                        {instrument === null
                                            ? 'Nog niet geplaatst.'
                                            : `Bij: ${instrument}.`}
                                    </p>
                                </li>
                            );
                        })}
                    </ul>
                </div>

                <div className="space-y-3">
                    <h2 className="text-2xl font-semibold">Instrumenten</h2>
                    <ul className="space-y-3">
                        {puzzle.options.map((option) => {
                            const placed = fragments.find(
                                (fragment) =>
                                    assignments[fragment.id] === option.id,
                            );

                            return (
                                <li
                                    key={option.id}
                                    onDragOver={(event) =>
                                        event.preventDefault()
                                    }
                                    onDrop={(event) => {
                                        event.preventDefault();

                                        if (selectedFragmentId !== null) {
                                            assign(
                                                selectedFragmentId,
                                                option.id,
                                            );
                                        }
                                    }}
                                    className={`space-y-2 rounded-xl border-2 p-4 ${
                                        placed
                                            ? 'border-primary bg-accent'
                                            : 'border-border bg-background'
                                    }`}
                                >
                                    <p className="text-2xl font-semibold">
                                        {option.label}
                                    </p>
                                    <p className="text-lg">
                                        {placed
                                            ? `Fragment ${placed.position}`
                                            : 'Nog leeg.'}
                                    </p>
                                    <div className="flex flex-wrap gap-2">
                                        <Button
                                            type="button"
                                            className="h-12 text-lg"
                                            disabled={
                                                selectedFragmentId === null
                                            }
                                            onClick={() => {
                                                if (
                                                    selectedFragmentId !== null
                                                ) {
                                                    assign(
                                                        selectedFragmentId,
                                                        option.id,
                                                    );
                                                }
                                            }}
                                        >
                                            Plaats hier
                                        </Button>
                                        {placed ? (
                                            <Button
                                                type="button"
                                                variant="outline"
                                                className="h-12 text-lg"
                                                onClick={() =>
                                                    unassign(option.id)
                                                }
                                            >
                                                Losmaken
                                            </Button>
                                        ) : null}
                                    </div>
                                </li>
                            );
                        })}
                    </ul>
                </div>
            </div>

            <div className="flex flex-col items-center gap-3">
                <p className="text-xl" aria-live="polite">
                    {selectedFragment === undefined
                        ? 'Kies een fragment om te plaatsen.'
                        : `Fragment ${selectedFragment.position} is gekozen. Tik nu op een instrument.`}
                </p>
                <p className="text-lg text-muted-foreground">
                    {assignedCount} van {fragments.length} fragmenten geplaatst.
                </p>
                <Button
                    className="h-16 w-full max-w-md text-2xl"
                    onClick={submit}
                    disabled={!allPlaced || sending}
                >
                    {sending ? 'Bezig…' : 'Klaar'}
                </Button>
            </div>
        </section>
    );
}
