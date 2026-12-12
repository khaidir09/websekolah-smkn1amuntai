/** Label jurusan per tingkat, sama dengan beranda lama (kelas X sudah memakai nama kurikulum baru). */
const LABELS: Record<string, Record<string, string>> = {
  x: { mm: 'DKV', tkj: 'TJKT', bdp: 'Bisnis Digital', otkp: 'MPLB', akl: 'AKT', fkk: 'Tek. Farmasi' },
  xi: { mm: 'Multimedia', tkj: 'TKJ', bdp: 'BDP', otkp: 'OTKP', akl: 'AKL', fkk: 'FKK' },
  xii: { mm: 'Multimedia', tkj: 'TKJ', bdp: 'BDP', otkp: 'OTKP', akl: 'AKL', fkk: 'FKK' },
}
const GRADES = [['x', 'Kelas X'], ['xi', 'Kelas XI'], ['xii', 'Kelas XII']] as const

export interface GradeStats { key: string, title: string, total: number, rows: Array<{ label: string, value: number }> }

/** `by_class` dari API (`x_mm`, `xi_tkj`, …) → kartu per tingkat. */
export function groupStudents(byClass: Record<string, number>): GradeStats[] {
  return GRADES.map(([grade, title]) => {
    const rows = Object.entries(LABELS[grade]!).map(([major, label]) => ({ label, value: byClass[`${grade}_${major}`] ?? 0 }))
    return { key: grade, title, total: rows.reduce((sum, r) => sum + r.value, 0), rows }
  })
}
