<?php

namespace App\Livewire\Shared\Traits;

use App\Models\Sector;
use App\Models\Institution;
use Illuminate\Support\Facades\DB;

trait HasGlobalFilters
{
    // Filters
    public ?string $fy = null;
    public ?int $sector_id = null;
    public ?int $institution_id = null;

    // Options
    public array $fyOptions = [];
    public $sectorOptions = [];       // Collection
    public $institutionOptions = [];  // Collection

    // =====================================================
    // Permission helpers (same as Home)
    // =====================================================
    private function privilegedRoles(): array
    {
        return ['ES', 'NP Commissioner', 'ZPC Planning Officer', 'Admin', 'Super admin', 'Chairman ZPC'];
    }

    private function isPrivilegedUser(): bool
    {
        $u = auth()->user();
        return $u && $u->hasAnyRole($this->privilegedRoles());
    }

    private function allowedInstitutionIdsForUser(): array
    {
        if ($this->isPrivilegedUser()) {
            return []; // no restriction
        }

        // 1) many-to-many mapping
        $ids = DB::table('institution_users')
            ->where('user_id', auth()->id())
            ->pluck('institution_id')
            ->map(fn ($x) => (int)$x)
            ->toArray();

        // 2) fallback to users.institution_id
        if (empty($ids)) {
            $u = auth()->user();
            if ($u && !empty($u->institution_id)) {
                $ids = [(int)$u->institution_id];
            }
        }

        return empty($ids) ? [-999999] : array_values(array_unique($ids));
    }

    public function initGlobalFilters(): void
    {
        // Financial Year options
        $years = DB::table('concept_notes')
            ->selectRaw("DISTINCT COALESCE(YEAR(startdate), YEAR(created_at)) as y")
            ->orderByDesc('y')
            ->pluck('y')
            ->filter()
            ->values()
            ->toArray();

        $this->fyOptions = array_map(fn ($y) => (string)$y, $years);

        // Allowed institutions for this user
        $allowedInstIds = $this->allowedInstitutionIdsForUser();

        // Institution options (restricted for non-privileged)
        $instQuery = Institution::query()->select('id', 'name')->orderBy('name', 'asc');
        if (!empty($allowedInstIds)) {
            $instQuery->whereIn('id', $allowedInstIds);
        }
        $this->institutionOptions = $instQuery->get();

        // Sector options (restricted by allowed institutions)
        $sectorQuery = Sector::query()
            ->select('sectors.id', 'sectors.name')
            ->join('institution_sector as isec', 'isec.sector_id', '=', 'sectors.id')
            ->groupBy('sectors.id', 'sectors.name')
            ->orderBy('sectors.name', 'asc');

        if (!empty($allowedInstIds)) {
            $sectorQuery->whereIn('isec.institution_id', $allowedInstIds);
        }

        $this->sectorOptions = $sectorQuery->get();
    }
}
