import { Head } from '@inertiajs/react';

type Summary = {
    surat_masuk: {
        total: number;
        belum_didisposisi: number;
        sudah_didisposisi: number;
    };
    surat_keluar: {
        total: number;
    };
    disposisi: {
        total: number;
        pending: number;
        proses: number;
        selesai: number;
    };
};

type Props = {
    filters: {
        tanggal_awal: string;
        tanggal_akhir: string;
    };
    summary: Summary;
};

export default function LaporanPrint({ filters, summary }: Props) {
    return (
        <>
            <Head title="Cetak Laporan Persuratan" />
            <style>{`
                @media print {
                    .print-hidden { display: none !important; }
                    body { background: white !important; color: black !important; }
                    main { max-width: none !important; padding: 0 !important; }
                    table { break-inside: avoid; }
                }
            `}</style>
            <main className="mx-auto max-w-4xl space-y-6 p-8 text-black">
                <div className="flex items-start justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-bold">Laporan Persuratan</h1>
                        <p className="mt-2">
                            Periode: {filters.tanggal_awal} s.d. {filters.tanggal_akhir}
                        </p>
                    </div>
                    <button
                        className="print-hidden rounded-md border px-4 py-2"
                        onClick={() => window.print()}
                        type="button"
                    >
                        Cetak
                    </button>
                </div>

                <table className="w-full border-collapse text-sm">
                    <thead>
                        <tr>
                            <th className="border px-3 py-2 text-left">Kategori</th>
                            <th className="border px-3 py-2 text-left">Rincian</th>
                            <th className="border px-3 py-2 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td className="border px-3 py-2" rowSpan={3}>Surat masuk</td>
                            <td className="border px-3 py-2">Total</td>
                            <td className="border px-3 py-2 text-right">{summary.surat_masuk.total}</td>
                        </tr>
                        <tr>
                            <td className="border px-3 py-2">Belum didisposisi</td>
                            <td className="border px-3 py-2 text-right">{summary.surat_masuk.belum_didisposisi}</td>
                        </tr>
                        <tr>
                            <td className="border px-3 py-2">Sudah didisposisi</td>
                            <td className="border px-3 py-2 text-right">{summary.surat_masuk.sudah_didisposisi}</td>
                        </tr>
                        <tr>
                            <td className="border px-3 py-2">Surat keluar</td>
                            <td className="border px-3 py-2">Total</td>
                            <td className="border px-3 py-2 text-right">{summary.surat_keluar.total}</td>
                        </tr>
                        <tr>
                            <td className="border px-3 py-2" rowSpan={4}>Disposisi</td>
                            <td className="border px-3 py-2">Total</td>
                            <td className="border px-3 py-2 text-right">{summary.disposisi.total}</td>
                        </tr>
                        <tr>
                            <td className="border px-3 py-2">Pending</td>
                            <td className="border px-3 py-2 text-right">{summary.disposisi.pending}</td>
                        </tr>
                        <tr>
                            <td className="border px-3 py-2">Proses</td>
                            <td className="border px-3 py-2 text-right">{summary.disposisi.proses}</td>
                        </tr>
                        <tr>
                            <td className="border px-3 py-2">Selesai</td>
                            <td className="border px-3 py-2 text-right">{summary.disposisi.selesai}</td>
                        </tr>
                    </tbody>
                </table>
            </main>
        </>
    );
}
