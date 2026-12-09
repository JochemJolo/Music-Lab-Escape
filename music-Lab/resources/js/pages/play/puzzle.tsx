import { useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';

type PuzzleOption = {
    id: number;
    label: string;
};

type Puzzle = {
    type: 'A' | 'B' | 'C';
    question: string;
    options: PuzzleOption[];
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
    const [sending, setSending] = useState(false);

    const choose = (optionId: number) => {
        if (sending) {
            return;
        }

        setSending(true);

        // Eén klik is direct het antwoord (DEC-009). De server beoordeelt het
        // en de client krijgt de uitslag pas bij de onthulling.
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
        <>
            <Head title="Puzzel" />
            <div className="flex min-h-screen flex-col items-center justify-center bg-background px-6 py-10 text-foreground">
                <main className="w-full max-w-4xl space-y-6">
                    <header className="space-y-1 text-center">
                        <p className="text-lg text-muted-foreground">
                            Sessie {sessionCode} · {playerName}
                        </p>
                        <h1 className="text-3xl font-bold sm:text-4xl">
                            {puzzle.question}
                        </h1>
                    </header>

                    {puzzle.type !== 'A' ? (
                        <div className="rounded-xl border bg-card p-8 text-center text-2xl">
                            Deze puzzel kan nog niet worden gespeeld.
                        </div>
                    ) : (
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

                            {errors.answer ? (
                                <p
                                    role="alert"
                                    className="text-center text-lg font-semibold text-destructive"
                                >
                                    {errors.answer}
                                </p>
                            ) : null}
                        </section>
                    )}
                </main>
            </div>
        </>
    );
}
