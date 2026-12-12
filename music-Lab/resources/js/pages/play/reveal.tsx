import { Head, router } from '@inertiajs/react';
import { CheckCircle2, CircleHelp, XCircle } from 'lucide-react';
import { Button } from '@/components/ui/button';

type AnswerPair = {
    position: number;
    instrument: string;
};

type Puzzle = {
    type: 'A' | 'B' | 'C';
    question: string;
    correctAnswer: string | null;
    correctPairs: AnswerPair[] | null;
};

type Props = {
    playerName: string;
    sessionCode: string;
    puzzle: Puzzle;
    chosenAnswer: string | null;
    chosenPairs: AnswerPair[] | null;
    isCorrect: boolean | null;
};

export default function Reveal({
    playerName,
    sessionCode,
    puzzle,
    chosenAnswer,
    chosenPairs,
    isCorrect,
}: Props) {
    const correct = isCorrect === true;
    const wrong = isCorrect === false;
    const hasCorrectPairs =
        puzzle.correctPairs !== null && puzzle.correctPairs.length > 0;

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

                        {hasCorrectPairs ? (
                            <div className="space-y-2">
                                <p className="text-2xl">Het juiste antwoord:</p>
                                <ul className="mx-auto w-fit space-y-1 text-left text-xl">
                                    {puzzle.correctPairs?.map((pair) => (
                                        <li key={pair.position}>
                                            Fragment {pair.position}:{' '}
                                            <span className="font-bold">
                                                {pair.instrument}
                                            </span>
                                        </li>
                                    ))}
                                </ul>
                            </div>
                        ) : (
                            <p className="text-2xl">
                                Het juiste antwoord is{' '}
                                <span className="font-bold">
                                    {puzzle.correctAnswer ?? 'onbekend'}
                                </span>
                                .
                            </p>
                        )}

                        {chosenPairs !== null && chosenPairs.length > 0 ? (
                            <div className="space-y-2">
                                <p className="text-xl">Jij koos:</p>
                                <ul className="mx-auto w-fit space-y-1 text-left text-lg">
                                    {chosenPairs.map((pair) => (
                                        <li key={pair.position}>
                                            Fragment {pair.position}:{' '}
                                            <span className="font-semibold">
                                                {pair.instrument}
                                            </span>
                                        </li>
                                    ))}
                                </ul>
                            </div>
                        ) : chosenAnswer !== null ? (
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
