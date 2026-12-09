import type { FormEvent } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';

type PuzzleSet = {
    id: number;
    name: string;
    description: string | null;
    puzzleCount: number;
};

export default function HostCreate({
    puzzleSets,
}: {
    puzzleSets: PuzzleSet[];
}) {
    const { data, setData, post, processing, errors } = useForm({
        puzzle_set_id: puzzleSets[0]?.id ?? 0,
    });

    const submit = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        post('/host/sessions');
    };

    return (
        <>
            <Head title="Sessie starten" />
            <div className="flex min-h-screen flex-col items-center justify-center bg-background px-6 py-12 text-foreground">
                <main className="w-full max-w-2xl space-y-8">
                    <div className="space-y-3 text-center">
                        <p className="text-lg text-muted-foreground">
                            Je hebt geen account nodig.
                        </p>
                        <h1 className="text-4xl font-bold">
                            Kies een puzzelset
                        </h1>
                        <p className="text-xl">
                            Daarna krijg je een code voor de klas.
                        </p>
                    </div>

                    {puzzleSets.length === 0 ? (
                        <Card>
                            <CardContent className="py-8 text-center text-xl">
                                Er zijn nog geen puzzelsets. Vraag de beheerder
                                om de set te laden.
                            </CardContent>
                        </Card>
                    ) : (
                        <form onSubmit={submit} className="space-y-6">
                            <fieldset className="space-y-3">
                                <legend className="sr-only">
                                    Puzzelset kiezen
                                </legend>
                                {puzzleSets.map((puzzleSet) => {
                                    const selected =
                                        data.puzzle_set_id === puzzleSet.id;

                                    return (
                                        <label
                                            key={puzzleSet.id}
                                            className={`flex cursor-pointer items-start gap-4 rounded-xl border p-5 transition-colors ${
                                                selected
                                                    ? 'border-primary bg-primary/5'
                                                    : 'bg-card hover:bg-accent'
                                            }`}
                                        >
                                            <input
                                                type="radio"
                                                name="puzzle_set_id"
                                                value={puzzleSet.id}
                                                checked={selected}
                                                onChange={() =>
                                                    setData(
                                                        'puzzle_set_id',
                                                        puzzleSet.id,
                                                    )
                                                }
                                                className="mt-1 size-6 accent-primary"
                                            />
                                            <span className="space-y-1">
                                                <span className="block text-2xl font-semibold">
                                                    {puzzleSet.name}
                                                </span>
                                                {puzzleSet.description ? (
                                                    <span className="block text-lg text-muted-foreground">
                                                        {puzzleSet.description}
                                                    </span>
                                                ) : null}
                                                <span className="block text-lg">
                                                    {puzzleSet.puzzleCount}{' '}
                                                    {puzzleSet.puzzleCount === 1
                                                        ? 'puzzel'
                                                        : 'puzzels'}
                                                </span>
                                            </span>
                                        </label>
                                    );
                                })}
                            </fieldset>

                            <InputError message={errors.puzzle_set_id} />

                            <Button
                                type="submit"
                                className="h-16 w-full text-2xl"
                                disabled={processing}
                            >
                                Start de sessie
                            </Button>
                        </form>
                    )}

                    <div className="text-center">
                        <Link
                            href="/"
                            className="text-lg underline underline-offset-4"
                        >
                            Terug naar het begin
                        </Link>
                    </div>
                </main>
            </div>
        </>
    );
}
