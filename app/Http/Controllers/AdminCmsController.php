<?php

namespace App\Http\Controllers;

use App\Models\Collaboration;
use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Stat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCmsController extends Controller
{
    public function dashboard(): View
    {
        $settings = SiteSetting::allAsMap();
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        $stats = Stat::orderBy('sort_order')->orderBy('id')->get();
        $services = Service::orderBy('sort_order')->orderBy('id')->get();
        $projects = Project::orderBy('sort_order')->orderBy('id')->get();
        $collaborations = Collaboration::orderBy('type')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.dashboard', compact(
            'settings',
            'slides',
            'stats',
            'services',
            'projects',
            'collaborations'
        ));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $allowedKeys = [
            'theme_preset', 'portrait_grayscale', 'monogram',
            'display_name', 'full_name', 'nickname', 'eyebrow', 'tagline',
            'hero_summary', 'hero_cta_primary', 'hero_cta_secondary', 'signature_text',
            'about_heading', 'about_p1', 'about_p2', 'about_p3', 'skills_csv',
            'pull_quote', 'career_heading', 'career_timeline',
            'projects_heading', 'projects_subtitle',
            'collab_heading', 'collab_subtitle',
            'contact_heading', 'contact_subtitle',
            'github_url', 'tiktok_url', 'linkedin_url', 'whatsapp_url', 'email', 'cv_url', 'footer_copyright',
            'seo_title', 'seo_description', 'seo_keywords',
        ];

        foreach ($allowedKeys as $key) {
            if ($request->has($key)) {
                SiteSetting::setValue($key, (string) $request->input($key));
            }
        }

        // Handle checkbox for grayscale if design tab submitted
        if ($request->input('_section') === 'design') {
            SiteSetting::setValue('portrait_grayscale', $request->has('portrait_grayscale') ? '1' : '0', 'design');
        }

        // Handle image uploads (Hero, About, Career portraits)
        $uploadDir = public_path('uploads');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach (['hero_portrait', 'about_portrait', 'career_portrait'] as $imageKey) {
            if ($request->hasFile($imageKey)) {
                $request->validate([
                    $imageKey => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                ]);
                $file = $request->file($imageKey);
                $filename = $imageKey.'-'.time().'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);
                SiteSetting::setValue($imageKey, '/uploads/'.$filename, 'media');
            }
        }

        // Handle CV PDF upload
        if ($request->hasFile('cv_file')) {
            $request->validate([
                'cv_file' => ['file', 'mimes:pdf', 'max:10240'],
            ]);
            $file = $request->file('cv_file');
            $filename = 'Engku-Helmy-Profile-'.time().'.pdf';
            $file->move($uploadDir, $filename);
            SiteSetting::setValue('cv_url', '/uploads/'.$filename, 'contact');
        }

        $tab = $request->input('_tab', 'profil');

        return redirect()->route('admin.dashboard', ['tab' => $tab])
            ->with('status', 'Tetapan berjaya disimpan ke pangkalan data!');
    }

    public function updateInline(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:100'],
            'value' => ['nullable', 'string', 'max:5000'],
        ]);

        $allowed = [
            'display_name', 'full_name', 'eyebrow', 'tagline', 'hero_summary',
            'hero_cta_primary', 'hero_cta_secondary', 'signature_text',
            'about_heading', 'about_p1', 'about_p2', 'about_p3',
            'pull_quote', 'career_heading', 'career_timeline',
            'projects_heading', 'projects_subtitle',
            'collab_heading', 'collab_subtitle',
            'contact_heading', 'contact_subtitle', 'footer_copyright',
        ];

        if (! in_array($validated['key'], $allowed, true)) {
            return response()->json(['ok' => false, 'message' => 'Medan tidak dibenarkan.'], 422);
        }

        SiteSetting::setValue($validated['key'], trim((string) ($validated['value'] ?? '')));

        return response()->json(['ok' => true, 'message' => 'Disimpan!']);
    }

    public function uploadInlinePhoto(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'in:hero_portrait,about_portrait,career_portrait'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $uploadDir = public_path('uploads');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $file = $request->file('photo');
        $filename = $validated['key'].'-'.time().'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);
        $url = '/uploads/'.$filename;

        SiteSetting::setValue($validated['key'], $url, 'media');

        return response()->json(['ok' => true, 'url' => $url]);
    }

    // --- Hero Slides CRUD ---
    public function storeSlide(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'quote' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'link_label' => ['nullable', 'string', 'max:100'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['link_label'] = $data['link_label'] ?: 'Ketahui lebih lanjut';
        $data['link_url'] = $data['link_url'] ?: '#tentang';
        $data['sort_order'] = $data['sort_order'] ?? (HeroSlide::max('sort_order') + 1);

        HeroSlide::create($data);

        return redirect()->route('admin.dashboard', ['tab' => 'slides'])->with('status', 'Slaid Hero ditambah!');
    }

    public function updateSlide(Request $request, HeroSlide $slide): RedirectResponse
    {
        $data = $request->validate([
            'quote' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'link_label' => ['nullable', 'string', 'max:100'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $slide->update($data);

        return redirect()->route('admin.dashboard', ['tab' => 'slides'])->with('status', 'Slaid Hero dikemas kini!');
    }

    public function destroySlide(HeroSlide $slide): RedirectResponse
    {
        $slide->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'slides'])->with('status', 'Slaid Hero dipadam!');
    }

    // --- Stats CRUD ---
    public function storeStat(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'value' => ['required', 'string', 'max:100'],
            'label' => ['required', 'string', 'max:150'],
            'detail' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['icon'] = $data['icon'] ?: 'award';
        $data['sort_order'] = $data['sort_order'] ?? (Stat::max('sort_order') + 1);

        Stat::create($data);

        return redirect()->route('admin.dashboard', ['tab' => 'stats'])->with('status', 'Statistik ditambah!');
    }

    public function updateStat(Request $request, Stat $stat): RedirectResponse
    {
        $data = $request->validate([
            'value' => ['required', 'string', 'max:100'],
            'label' => ['required', 'string', 'max:150'],
            'detail' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $stat->update($data);

        return redirect()->route('admin.dashboard', ['tab' => 'stats'])->with('status', 'Statistik dikemas kini!');
    }

    public function destroyStat(Stat $stat): RedirectResponse
    {
        $stat->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'stats'])->with('status', 'Statistik dipadam!');
    }

    // --- Services CRUD ---
    public function storeService(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:1500'],
            'icon' => ['nullable', 'string', 'max:50'],
            'tags' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['icon'] = $data['icon'] ?: 'cpu';
        $data['sort_order'] = $data['sort_order'] ?? (Service::max('sort_order') + 1);

        Service::create($data);

        return redirect()->route('admin.dashboard', ['tab' => 'services'])->with('status', 'Kepakaran ditambah!');
    }

    public function updateService(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:1500'],
            'icon' => ['nullable', 'string', 'max:50'],
            'tags' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $service->update($data);

        return redirect()->route('admin.dashboard', ['tab' => 'services'])->with('status', 'Kepakaran dikemas kini!');
    }

    public function destroyService(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'services'])->with('status', 'Kepakaran dipadam!');
    }

    // --- Projects CRUD ---
    public function storeProject(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:120'],
            'status' => ['required', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:1500'],
            'url' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['icon'] = $data['icon'] ?: 'layers';
        $data['sort_order'] = $data['sort_order'] ?? (Project::max('sort_order') + 1);

        Project::create($data);

        return redirect()->route('admin.dashboard', ['tab' => 'projects'])->with('status', 'Projek ditambah!');
    }

    public function updateProject(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:120'],
            'status' => ['required', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:1500'],
            'url' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $project->update($data);

        return redirect()->route('admin.dashboard', ['tab' => 'projects'])->with('status', 'Projek dikemas kini!');
    }

    public function destroyProject(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'projects'])->with('status', 'Projek dipadam!');
    }

    // --- Collaborations CRUD ---
    public function storeCollaboration(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'type' => ['required', 'in:corporate,government'],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        if ($request->hasFile('logo')) {
            $uploadDir = public_path('uploads/logos');
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $file = $request->file('logo');
            $filename = 'logo-'.time().'-'.Str::random(5).'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $data['logo_path'] = '/uploads/logos/'.$filename;
        }
        unset($data['logo']);
        $data['sort_order'] = $data['sort_order'] ?? (Collaboration::where('type', $data['type'])->max('sort_order') + 1);

        Collaboration::create($data);

        return redirect()->route('admin.dashboard', ['tab' => 'collaborations'])->with('status', 'Kolaborasi ditambah!');
    }

    public function destroyCollaboration(Collaboration $collaboration): RedirectResponse
    {
        $collaboration->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'collaborations'])->with('status', 'Kolaborasi dipadam!');
    }

    // --- Change Admin Password ---
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();
        if (! Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('admin.dashboard', ['tab' => 'security'])
                ->withErrors(['current_password' => 'Kata laluan semasa tidak tepat.']);
        }

        $user->update(['password' => Hash::make($validated['new_password'])]);

        return redirect()->route('admin.dashboard', ['tab' => 'security'])
            ->with('status', 'Kata laluan admin berjaya ditukar!');
    }
}
