import { Head } from '@inertiajs/react';

/**
 * Het eindscherm is voor spelers en leerkracht hetzelfde: alleen "EINDE"
 * (DEC-003, SPEC-005).
 */
export default function Finished() {
    return (
        <>
            <Head title="Einde" />
            <div className="flex min-h-screen items-center justify-center bg-background px-6 py-12 text-foreground">
                <main className="text-center">
                    <h1 className="text-7xl font-bold tracking-[0.2em] sm:text-8xl">
                        EINDE
                    </h1>
                </main>
            </div>
        </>
    );
}
