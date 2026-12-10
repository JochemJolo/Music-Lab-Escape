import { Head, router } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { Button } from '@/components/ui/button';

type WaitStatus = 'waiting' | 'playing' | 'finished';

type Props = {
    playerName: string;
    sessionCode: string;
    status: WaitStatus;
    chosenAnswer: string | null;
};

export default function Wait({
    playerName,
    sessionCode,
    status,
    chosenAnswer,
}: Props) {
    return (
        <>
            <Head title="Wachten" />
            <div className="flex min-h-screen flex-col items-center justify-center bg-background px-6 py-12 text-foreground">
                <main className="w-full max-w-xl space-y-8 text-center">
                    <p className="text-lg text-muted-foreground">
                        Sessie {sessionCode}
                    </p>

                    <h1 className="text-4xl font-bold">Hoi {playerName}!</h1>

                    <div
                        className="space-y-5 rounded-xl border bg-card px-6 py-10 shadow-sm"
                        aria-live="polite"
                    >
                        {status === 'waiting' ? (
                            <p className="text-2xl">
                                Je doet mee. Wacht tot de leerkracht het spel
                                start.
                            </p>
                        ) : null}

                        {status === 'playing' ? (
                            <>
                                {chosenAnswer !== null ? (
                                    <>
                                        <p className="text-2xl font-semibold">
                                            Je antwoord is opgeslagen.
                                        </p>
                                        <p className="text-xl">
                                            Jouw antwoord:{' '}
                                            <span className="font-semibold">
                                                {chosenAnswer}
                                            </span>
                                        </p>
                                        <div className="flex flex-col items-center gap-2">
                                            <LoaderCircle
                                                className="size-10 animate-spin"
                                                aria-hidden="true"
                                            />
                                            <p className="text-xl">
                                                Wacht tot de leerkracht verder
                                                gaat.
                                            </p>
                                        </div>
                                    </>
                                ) : (
                                    <p className="text-2xl">
                                        Wacht tot de leerkracht verder gaat.
                                    </p>
                                )}
                            </>
                        ) : null}

                        {status === 'finished' ? (
                            <p className="text-2xl font-semibold">
                                Het spel is klaar.
                            </p>
                        ) : null}
                    </div>

                    <p className="text-lg text-muted-foreground">
                        Laat dit scherm openstaan.
                    </p>

                    <Button
                        variant="outline"
                        className="h-14 text-xl"
                        onClick={() => router.reload()}
                    >
                        Vernieuwen
                    </Button>
                </main>
            </div>
        </>
    );
}
