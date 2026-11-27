import { Link } from '@inertiajs/react';
import { ArrowLeft, Megaphone, Sparkles } from 'lucide-react';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="auth-page relative flex min-h-svh flex-col items-center justify-center overflow-hidden bg-linear-to-br from-[#0f766e] via-[#0e7490] to-[#1d4ed8] px-4 py-10 sm:px-6">
            <div
                aria-hidden="true"
                className="pointer-events-none absolute -top-32 -right-20 size-96 rounded-full bg-white/10"
            />
            <div
                aria-hidden="true"
                className="pointer-events-none absolute -bottom-36 -left-20 size-72 rounded-full bg-white/10"
            />
            <div className="relative z-10 w-full max-w-md">
                <div className="rounded-3xl border border-white/40 bg-white p-7 shadow-[0_24px_70px_rgba(15,23,42,0.22)] sm:p-9">
                    <Link
                        href={home()}
                        className="mb-7 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition-colors hover:text-teal-700"
                    >
                        <ArrowLeft className="size-4" />
                        Kembali ke beranda
                    </Link>

                    <div className="mb-8 text-center">
                        <div className="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-linear-to-br from-teal-700 to-teal-500 text-white shadow-lg shadow-teal-900/20">
                            <Megaphone className="size-7" />
                        </div>
                        <span className="mb-3 inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                            <Sparkles className="size-3.5" />
                            Portal Warga
                        </span>
                        <h1 className="text-xl font-semibold tracking-tight text-slate-900">
                            {title}
                        </h1>
                        <p className="mt-2 text-sm text-slate-500">
                            {description}
                        </p>
                    </div>

                    {children}
                </div>
                <p className="mt-6 text-center text-xs text-white/80">
                    SuaraDesa &mdash; Sistem Pengaduan Masyarakat
                </p>
            </div>
        </div>
    );
}
