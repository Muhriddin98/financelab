<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesContent;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    use ManagesContent;

    public const TYPES = [
        'founder' => 'Founder (Asoschi bloki)',
        'advisor' => 'Advisor (jamoa kartasi)',
        'emerging' => 'Emerging talent (yosh mutaxassis)',
    ];

    public function index()
    {
        $members = TeamMember::orderByRaw("FIELD(type, 'founder', 'advisor', 'emerging')")
            ->orderBy('sort_order')->orderBy('locale')->get();

        return view('admin.team.index', compact('members'));
    }

    public function create()
    {
        return view('admin.team.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_published'] = $request->boolean('is_published');
        $data['photo'] = $this->upload($request, 'photo', 'uploads/team', null, $this->slug($request));

        TeamMember::create($data);

        return redirect()->route('admin.team.index')->with('success', 'Jamoa a’zosi qo‘shildi.');
    }

    public function edit(TeamMember $team)
    {
        return view('admin.team.edit', ['member' => $team]);
    }

    public function update(Request $request, TeamMember $team)
    {
        $data = $this->validated($request);
        $data['is_published'] = $request->boolean('is_published');
        $data['photo'] = $this->upload($request, 'photo', 'uploads/team', $team->photo, $this->slug($request));

        $team->update($data);

        return redirect()->route('admin.team.index')->with('success', 'Jamoa a’zosi yangilandi.');
    }

    public function destroy(TeamMember $team)
    {
        $this->deleteFile($team->photo);
        $team->delete();

        return redirect()->route('admin.team.index')->with('success', 'Jamoa a’zosi o‘chirildi.');
    }

    protected function slug(Request $request): string
    {
        return Str::slug((string) $request->input('name')) ?: 'team-member';
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'locale' => ['required', 'in:en,ru,uz'],
            'type' => ['required', 'in:founder,advisor,emerging'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }
}
