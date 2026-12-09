import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

export default function HostCreate() {
    return (
        <>
            <Head title="Sessie starten" />
            <div className="flex min-h-screen flex-col items-center justify-center bg-background px-6 py-12 text-foreground">
                <main className="w-full max-w-xl space-y-6 text-center">
                    <h1 className="text-4xl font-bold">Sessie starten</h1>
                    <p className="text-xl">
                        Dit scherm volgt in de volgende stap (SPEC-006).
                    </p>
                    <Button asChild variant="outline" className="h-14 text-xl">
                        <Link href="/">Terug naar start</Link>
                    </Button>
                </main>
            </div>
        </>
    );
}
