<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;   // ✅ muhimu sana
use Illuminate\Support\Facades\DB;

class apiClientController extends Controller
{
    /**
     * GET /api/projects
     * Orodha ya miradi kwa taasisi husika (tenant isolation)
     */
    public function index(Request $request)
    {
        // Institution code imewekwa na middleware: resolve.institution
        $inst = $request->attributes->get('institution_code');

        return Project::query()
            ->where('institution_code', $inst)
            ->select([
                'project_code',
                'project_name',
                'project_type',
                'implementing_ministry',
                'budget_planned',
                'budget_spent',
                'implementation_percentage',
                'project_status',
                'project_value_category',
                'region',
                'district',
                'latitude',
                'longitude',
                'updated_at',
            ])
            ->orderByDesc('updated_at')
            ->get();
    }

    /**
     * GET /api/projects/dashboard
     * Dashboard ya muhtasari wa miradi
     */
    public function dashboard(Request $request)
    {
        $inst = $request->attributes->get('institution_code');

        $base = Project::where('institution_code', $inst);

        return response()->json([
            'institution_code' => $inst,
            'total_projects' => (clone $base)->count(),
            'ongoing' => (clone $base)->where('project_status', 'Unaendelea')->count(),
            'completed' => (clone $base)->where('project_status', 'Umekamilika')->count(),
            'not_started' => (clone $base)->where('project_status', 'Haujaanza')->count(),
            'total_budget_planned' => (float) (clone $base)->sum('budget_planned'),
            'total_budget_spent' => (float) (clone $base)->sum('budget_spent'),
            'above_1b' => (clone $base)->where('project_value_category', '>=1B')->count(),
            'below_1b' => (clone $base)->where('project_value_category', '<1B')->count(),
        ]);
    }

    /**
     * GET /api/projects/by-ministry
     */
    public function byMinistry(Request $request)
    {
        $inst = $request->attributes->get('institution_code');

        return Project::query()
            ->where('institution_code', $inst)
            ->selectRaw("
                implementing_ministry as ministry,
                COUNT(*) as total_projects,
                SUM(CASE WHEN project_status='Unaendelea' THEN 1 ELSE 0 END) as ongoing,
                SUM(CASE WHEN project_status='Umekamilika' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN project_status='Haujaanza' THEN 1 ELSE 0 END) as not_started
            ")
            ->groupBy('implementing_ministry')
            ->orderByDesc('total_projects')
            ->get();
    }

    /**
     * GET /api/projects/large
     */
    public function large(Request $request)
    {
        $inst = $request->attributes->get('institution_code');

        return Project::where('institution_code', $inst)
            ->where('project_value_category', '>=1B')
            ->get();
    }

    /**
     * GET /api/projects/small
     */
    public function small(Request $request)
    {
        $inst = $request->attributes->get('institution_code');

        return Project::where('institution_code', $inst)
            ->where('project_value_category', '<1B')
            ->get();
    }

    /**
     * GET /api/projects/map
     */
    public function map(Request $request)
    {
        $inst = $request->attributes->get('institution_code');

        return Project::where('institution_code', $inst)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select([
                'project_code',
                'project_name',
                'project_status',
                'implementation_percentage',
                'latitude',
                'longitude',
                'region',
                'district',
            ])
            ->get();
    }
}
