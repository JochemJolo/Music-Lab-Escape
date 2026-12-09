import type { FormEvent } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

export default function Join() {
    const { data, setData, post, processing, errors } = useForm({
        code: '',
        name: '',
    });

    const submit = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        post('/join');
    };

    return (
        <>
            <Head title="Meedoen" />
            <div className="flex min-h-screen flex-col items-center justify-center bg-background px-6 py-12 text-foreground">
                <main className="w-full max-w-lg space-y-6">
                    <Link
                        href="/"
                        className="text-lg text-muted-foreground underline underline-offset-4"
                    >
                        ← Terug naar start
                    </Link>

                    <Card>
                        <CardHeader>
                            <CardTitle className="text-3xl">
                                Doe je mee?
                            </CardTitle>
                            <CardDescription className="text-lg">
                                Vul de code van je leerkracht in en kies je
                                naam.
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <form onSubmit={submit} className="space-y-6">
                                <div className="grid gap-2">
                                    <Label htmlFor="code" className="text-lg">
                                        Sessiecode
                                    </Label>
                                    <Input
                                        id="code"
                                        name="code"
                                        value={data.code}
                                        onChange={(event) =>
                                            setData('code', event.target.value)
                                        }
                                        required
                                        autoFocus
                                        autoComplete="off"
                                        maxLength={12}
                                        className="h-14 text-2xl tracking-[0.2em] uppercase"
                                        aria-invalid={Boolean(errors.code)}
                                        aria-describedby={
                                            errors.code
                                                ? 'code-error'
                                                : undefined
                                        }
                                    />
                                    <InputError
                                        id="code-error"
                                        message={errors.code}
                                        className="text-base"
                                    />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="name" className="text-lg">
                                        Gebruikersnaam
                                    </Label>
                                    <Input
                                        id="name"
                                        name="name"
                                        value={data.name}
                                        onChange={(event) =>
                                            setData('name', event.target.value)
                                        }
                                        required
                                        autoComplete="off"
                                        maxLength={20}
                                        className="h-14 text-2xl"
                                        aria-invalid={Boolean(errors.name)}
                                        aria-describedby={
                                            errors.name
                                                ? 'name-error'
                                                : undefined
                                        }
                                    />
                                    <InputError
                                        id="name-error"
                                        message={errors.name}
                                        className="text-base"
                                    />
                                </div>

                                <Button
                                    type="submit"
                                    disabled={processing}
                                    className="h-16 w-full text-2xl"
                                >
                                    Meedoen
                                </Button>
                            </form>
                        </CardContent>
                    </Card>

                    <p className="text-center text-lg text-muted-foreground">
                        Je hebt geen account nodig.
                    </p>
                </main>
            </div>
        </>
    );
}
