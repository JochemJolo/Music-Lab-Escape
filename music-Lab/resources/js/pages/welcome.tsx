import { Head, Link, usePage } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { login } from '@/routes';

export default function Welcome() {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Music Lab" />
            <div className="flex min-h-screen flex-col items-center justify-center bg-background px-6 py-12 text-foreground">
                <main className="w-full max-w-xl space-y-10 text-center">
                    <div className="space-y-3">
                        <p className="text-xl text-muted-foreground">
                            Muziekquiz over instrumenten
                        </p>
                        <h1 className="text-5xl font-bold tracking-tight">
                            Music Lab
                        </h1>
                        <p className="text-xl">
                            Speel mee en ontdek de instrumenten.
                        </p>
                    </div>

                    <div className="grid gap-4">
                        <Button asChild className="h-16 w-full text-2xl">
                            <Link href="/host/sessions/create">
                                Sessie starten
                            </Link>
                        </Button>
                        <Button
                            asChild
                            variant="outline"
                            className="h-16 w-full text-2xl"
                        >
                            <Link href="/join">Code invullen</Link>
                        </Button>
                    </div>

                    <div className="text-lg text-muted-foreground">
                        {auth.user ? (
                            <Link
                                href="/dashboard"
                                className="underline underline-offset-4"
                            >
                                Naar het dashboard
                            </Link>
                        ) : (
                            <Link
                                href={login()}
                                className="underline underline-offset-4"
                            >
                                Inloggen (hoeft niet)
                            </Link>
                        )}
                    </div>
                </main>
            </div>
        </>
    );
}
