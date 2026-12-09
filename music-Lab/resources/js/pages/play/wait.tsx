import { Head } from '@inertiajs/react';

export default function Wait({
    playerName,
    sessionCode,
}: {
    playerName: string;
    sessionCode: string;
}) {
    return (
        <>
            <Head title="Wachten" />
            <div className="flex min-h-screen flex-col items-center justify-center bg-background px-6 py-12 text-foreground">
                <main className="w-full max-w-xl space-y-8 text-center">
                    <p className="text-lg text-muted-foreground">
                        Sessie {sessionCode}
                    </p>

                    <h1 className="text-4xl font-bold">Hoi {playerName}!</h1>

                    <div className="rounded-xl border bg-card px-6 py-10 shadow-sm">
                        <p className="text-2xl">
                            Je doet mee. Wacht tot de leerkracht het spel start.
                        </p>
                    </div>

                    <p className="text-lg text-muted-foreground">
                        Laat dit scherm openstaan.
                    </p>
                </main>
            </div>
        </>
    );
}
