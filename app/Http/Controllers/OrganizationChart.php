<?php

namespace App\Http\Controllers;

class OrganizationChart
{
    public static function defaultText(): string
    {
        return <<<'TEXT'
Rektor | Prof. Dr. Ir. Tri Yogi Yuwono, DEA, IPU, ASEAN.Eng.
  Kepala Klinik | dr. Paramita Sari, M.Sc
    Penanggung Jawab Pelayanan | dr. Paramita Sari, M.Sc
      Penanggung Jawab Operasional | dr. David Sajid Muhammad
        Tim Mutu |
          Ketua | drg. Umi Hanik, M.Kes.
          Anggota | Imamatul Faizah, S.Kep.Ns., M.Tr.Kep
        Unit Pelayanan Medis | dr. David Sajid Muhammad
          Tenaga Kesehatan |
            Dokter Umum | dr. Paramita Sari, M.Sc
            Dokter Umum | dr. David Sajid Muhammad
            Dokter Gigi | drg. Dhiya Atika
            Perawat | Dr. Eppy Setiyowati, SPd., S.Kep., M.Kes
            Perawat | Arif Rahman Saleh, S.Kep
            Bidan | Yati Isnaini Safitri, SST., Bdn., M.Kes
          Tenaga Teknis Kefarmasian | Rista Ria Puspita, A.Md.Far.
        Unit Farmasi | Lubna Luk Luk S.Si, Apt.
        Unit Administrator & Pendaftaran | Arif Rahman Saleh, S.Kep
          Rekam Medis | Aknal Fahrizal, S.Kep., Ners
          IT | Abu Bakar, S.Kom.
        Unit Umum | Rukayani, S.E., M.M
          Kesehatan Lingkungan |
            Koordinator | Yauwan Tobing
            Staf | Lukiyono, S.S.T., M.T
          Sarana Prasarana | Tri Atomoko, S.E., M.M
          Security | Deny Yuli Purwadi
          Cleaning Service | Zainal Arifin
TEXT;
    }

    /**
     * @return array<int, array{role: string, name: string, children: array}>
     */
    public static function parse(string $text): array
    {
        $entries = [];
        $previousLevel = 0;

        foreach (preg_split('/\R/', $text) ?: [] as $line) {
            if (trim($line) === '') {
                continue;
            }

            $indentation = strlen($line) - strlen(ltrim($line));
            $level = min(intdiv($indentation, 2), $previousLevel + 1);
            $parts = preg_split('/\s*\|\s*/', trim($line), 2);

            if (count($parts) < 2) {
                $parts = preg_split('/\s*:\s*/', trim($line), 2) ?: [];
            }

            $entries[] = [
                'level' => $level,
                'role' => trim($parts[0] ?? ''),
                'name' => trim($parts[1] ?? ''),
            ];
            $previousLevel = $level;
        }

        $buildTree = function (int &$index, int $level) use (&$buildTree, $entries): array {
            $nodes = [];

            while (isset($entries[$index]) && $entries[$index]['level'] >= $level) {
                $entry = $entries[$index++];
                $entry['children'] = $buildTree($index, $level + 1);
                unset($entry['level']);
                $nodes[] = $entry;
            }

            return $nodes;
        };

        $index = 0;

        return $buildTree($index, 0);
    }
}
