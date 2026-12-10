import { Head, router } from '@inertiajs/react';
import { CheckCircle2, CircleHelp, XCircle } from 'lucide-react';
import { Button } from '@/components/ui/button';

type Puzzle = {
    type: 'A' | 'B' | 'C';
    question: string;
    correctAnswer: string | null;
};

type Props = {
    playerName: string;
    sessionCode: string;
    puzzle: Puzzle;
    chosenAnswer: string | null;
    isCorrect: boolean | null;
};

export default function Reveal({
    playerName,
    sessionCode,
    puzzle,
    chosenAnswer,
    isCorrect,
}: Props) {
    const correct = isCorrect === true;
    const wrong = isCorrect === false;

    return (
        <>
            <Head title="Onthulling" />
            <div className="flex min-h-screen flex-col items-center justify-center bg-background px-6 py-10 text-foreground">
                <main className="w-full max-w-3xl space-y-8 text-center">
                    <p className="text-lg text-muted-foreground">
                        Sessie {sessionCode} · {playerName}
                    </p>

                    <section
                        aria-labelledby="reveal-heading"
                        className={`space-y-5 rounded-2xl border-4 p-8 ${
                            correct
                                ? 'border-emerald-600 bg-emerald-50 dark:bg-emerald-950'
                                : wrong
                                  ? 'border-red-600 bg-red-50 dark:bg-red-950'
                                  : 'border-border bg-card'
                        }`}
                    >
                        <div className="flex flex-col items-center gap-3">
                            {correct ? (
                                <CheckCircle2
                                    className="size-16 text-emerald-700 dark:text-emerald-400"
                                    aria-hidden="true"
                                />
                            ) : wrong ? (
                                <XCircle
                                    className="size-16 text-red-700 dark:text-red-400"
                                    aria-hidden="true"
                                />
                            ) : (
                                <CircleHelp
                                    className="size-16 text-muted-foreground"
                                    aria-hidden="true"
                                />
                            )}

                            <h1
                                id="reveal-heading"
                                className="text-4xl font-bold sm:text-5xl"
                            >
                                {correct
                                    ? 'Goed!'
                                    : wrong
                                      ? 'Helaas, dat is niet goed.'
                                      : 'Je hebt niet geantwoord.'}
                            </h1>
                        </div>

                        <p className="text-2xl">
                            Het juiste antwoord is{' '}
                            <span className="font-bold">
                                {puzzle.correctAnswer ?? 'onbekend'}
                            </span>
                            .
                        </p>

                        {chosenAnswer !== null ? (
                            <p className="text-xl">
                                Jij koos{' '}
                                <span className="font-semibold">
                                    {chosenAnswer}
                                </span>
                                .
                            </p>
                        ) : null}

                        <p className="text-lg text-muted-foreground">
                            {puzzle.question}
                        </p>
                    </section>

                    <div className="space-y-4">
                        <p className="text-xl">
                            Wacht tot de leerkracht op &quot;Volgende&quot;
                            drukt.
                        </p>
                        <Button
                            variant="outline"
                            className="h-14 text-xl"
                            onClick={() => router.reload()}
                        >
                            Vernieuwen
                        </Button>
                    </div>
                </main>
            </div>
        </>
    );
}
