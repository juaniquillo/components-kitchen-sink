<?php

declare(strict_types=1);

use App\Builder\Contracts\BuilderNode;
use App\Builder\Support\ThemeArchive;
use App\Builder\Support\WorkspaceRepository;
use App\Components\RouteCollectionGroup;
use App\Cruds\Actions\Validation\LaravelValidationLabelsAction;
use App\Cruds\Actions\Validation\LaravelValidationRulesAction;
use App\Cruds\CrudCollection;
use App\DesignSystem\DesignCanvas;
use App\DesignSystem\DesignSwitch;
use App\DesignSystem\DesignSystemCollection;
use App\DesignSystem\Examples\Dashboard;
use App\DesignSystem\Examples\Landing;
use App\Emails\EmailCollection;
use App\Home\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Juaniquillo\BackendDesignSystem\Components\Alert;
use Juaniquillo\BackendDesignSystem\Theme\AlertVariant;

Route::get('/', function () {
    // The site chrome answers the theme toggle, so the taste of the
    // package must too: base-dual keeps the zinc family while pairing
    // every ink with its dark counterpart. Base would leave headings
    // near-black in dark mode.
    $resolved = DesignSwitch::resolve('base-dual');

    $design = $resolved['design'];

    return view('index')
        ->with('hero', Home::hero($design))
        ->with('taste', Home::taste($design))
        ->with('counts', Home::counts($design))
        ->with('explore', Home::explore($design))
        ->with('footer', Home::footer($design));

})->name('home');

Route::get('components/{group?}', function (?string $group = null) {

    $groupKey = $group ?? 'backend-component';
    $routes = new RouteCollectionGroup;
    $group = $routes::get($groupKey);

    if (! $group) {
        return abort(404);
    }

    return view('component-group')
        ->with('name', $group['name'])
        ->with('groups', $group['components'])
        ->with('assets', $group['assets'])
        ->with('links', $routes::makeLinks($groupKey));

})->name('components');

Route::get('design-system/dashboard', function (Request $request) {
    return redirect()->route('design-system.dashboard', ['design' => (string) $request->query('design', 'classic')], 301);
});

Route::get('design-system/{design}/dashboard', function (string $design) {
    $resolved = DesignSwitch::resolve($design);

    $design = $resolved['design'];
    $flash = session('dashboard-notice');

    return view('design-system-dashboard')
        ->with('design', $design)
        ->with('designs', $resolved['designs'])
        ->with('bodyClass', DesignCanvas::dashboard($resolved['key']))
        ->with('breadcrumb', Dashboard::breadcrumb($design))
        ->with('title', Dashboard::title($design))
        ->with('subtitle', Dashboard::subtitle($design))
        ->with('actions', Dashboard::actions($design))
        ->with('notice', Dashboard::notice($design))
        ->with('flash', $flash === null ? null : Alert::make($design)->variant(AlertVariant::Success)->body((string) $flash)->live())
        ->with('kpis', Dashboard::kpis($design))
        ->with('revenue', Dashboard::revenue($design))
        ->with('channels', Dashboard::channels($design))
        ->with('invoices', Dashboard::invoices($design))
        ->with('invite', Dashboard::invite($design))
        ->with('sidebar', Dashboard::sidebar($design))
        ->with('sheet', Dashboard::menuSheet($design))
        ->with('brand', Dashboard::brand($design))
        ->with('dialog', Dashboard::newInvoiceDialog($design));

})->name('design-system.dashboard');

Route::post('design-system/{design}/dashboard/invite', function (Request $request, string $design) {
    DesignSwitch::resolve($design);

    $validated = $request->validate([
        'invite-email' => ['required', 'email'],
        'invite-role' => ['required', 'in:member,admin'],
    ]);

    return back()->with('dashboard-notice', 'Invite sent to '.$validated['invite-email'].'.');
})->name('design-system.dashboard.invite');

Route::get('design-system/landing', function (Request $request) {
    return redirect()->route('design-system.landing', ['design' => (string) $request->query('design', 'classic')], 301);
});

Route::get('design-system/{design}/landing', function (string $design) {
    $resolved = DesignSwitch::resolve($design);

    $design = $resolved['design'];
    $flash = session('landing-notice');

    return view('design-system-landing')
        ->with('design', $design)
        ->with('designs', $resolved['designs'])
        ->with('bodyClass', DesignCanvas::dashboard($resolved['key']))
        ->with('flash', $flash === null ? null : Alert::make($design)->variant(AlertVariant::Success)->body((string) $flash)->live())
        ->with('hero', Landing::hero($design))
        ->with('preview', Landing::preview($design))
        ->with('proof', Landing::proof($design))
        ->with('features', Landing::features($design))
        ->with('pricing', Landing::pricing($design))
        ->with('faq', Landing::faq($design))
        ->with('newsletter', Landing::newsletter($design))
        ->with('footer', Landing::footer($design));

})->name('design-system.landing');

Route::post('design-system/{design}/landing/subscribe', function (Request $request, string $design) {
    DesignSwitch::resolve($design);

    $validator = Validator::make($request->all(), [
        'newsletter-email' => ['required', 'email'],
    ]);

    // Both outcomes land on the newsletter anchor: the form sits far
    // below the fold, and a redirect without a fragment strands the
    // visitor at the top of the page.
    $target = redirect()->to(route('design-system.landing', ['design' => $design]).'#newsletter');

    if ($validator->fails()) {
        return $target->withErrors($validator)->withInput();
    }

    return $target->with('landing-notice', 'You are on the list. See you Thursday.');
})->name('design-system.landing.subscribe');

// The gallery registers last: its optional {design} must not swallow
// the dashboard and landing routes above.
Route::get('design-system/{design?}', function (Request $request, ?string $design = null) {
    if ($design === null && $request->query('design') !== null) {
        return redirect()->route('design-system', ['design' => (string) $request->query('design')], 301);
    }

    $resolved = DesignSwitch::resolve($design ?? (string) config('backend-design-system.default', 'base'));

    return view('design-system')
        ->with('design', $resolved['design'])
        ->with('designs', $resolved['designs'])
        ->with('boxes', DesignSystemCollection::boxes($resolved['design']));

})->name('design-system');

Route::post('design-system/{design}/dashboard/invoice', function (Request $request, string $design) {
    DesignSwitch::resolve($design);

    $validated = $request->validate([
        'invoice-client' => ['required', 'string', 'max:255'],
        'invoice-amount' => ['nullable', 'numeric'],
        'invoice-due' => ['nullable', 'date'],
    ]);

    return back()->with('dashboard-notice', 'Invoice for '.$validated['invoice-client'].' created.');
})->name('design-system.dashboard.invoice');

Route::get('/cruds', function (Request $request) {

    $oldValues = $request->old();
    $errors = $request->session()->get('errors')?->toArray();

    $cruds = CrudCollection::list($oldValues, $errors);

    return view('cruds')
        ->with('cruds', $cruds);

})->name('cruds');

Route::get('/emails', function () {

    return view('emails')
        ->with('modals', EmailCollection::presentGroup());

})->name('emails');

Route::get('/emails/{name}', function (string $name) {

    $email = EmailCollection::getByIdentifier($name);

    if (! $email) {
        abort(404);
    }

    $mailer = $email::mailer();

    return new $mailer;

})->name('email.preview');

Route::get('/builder', function () {

    return view('builder-onboarding');

})->name('builder');

Route::post('/builder', function () {

    $repository = new WorkspaceRepository;

    $id = $repository->create(
        WorkspaceRepository::DEFAULT_NAME,
        BuilderNode::tree('n1', 'div'),
    );

    return redirect()->route('builder.workspace', ['workspace' => $id]);

})->name('builder.store');

Route::post('/builder/open', function (Request $request) {

    $id = WorkspaceRepository::idFromLink((string) $request->input('link', ''));

    if ($id === null) {
        return back()->with('builder-notice', 'That is not a workspace link. Paste the whole address, or the id at the end of it.');
    }

    if (! (new WorkspaceRepository)->exists($id)) {
        return back()->with('builder-notice', 'That workspace is not here any more.');
    }

    return redirect()->route('builder.workspace', ['workspace' => $id]);

})->name('builder.open');

Route::get('/builder/{workspace}', function (string $workspace) {

    $repository = new WorkspaceRepository;

    if (! WorkspaceRepository::validId($workspace)) {
        abort(404);
    }

    if (! $repository->exists($workspace)) {
        return redirect()
            ->route('builder')
            ->with('builder-notice', 'That workspace is not here any more.');
    }

    return view('builder', ['workspace' => $workspace]);

})->name('builder.workspace');

Route::get('/builder/{workspace}/export', function (string $workspace) {

    $found = (new WorkspaceRepository)->find($workspace);

    if ($found === null) {
        abort(404);
    }

    // The archive is written to a temporary file and handed to the browser;
    // nothing of the export stays on the server once it has been sent.
    $path = (new ThemeArchive)->write($found['themes']);

    return response()
        ->download(
            $path,
            (Str::slug($found['name']) ?: 'themes').'.zip',
            ['Content-Type' => 'application/zip'],
        )
        ->deleteFileAfterSend(true);

})->name('builder.export');

Route::post('/cruds', function (Request $request) {
    $identifier = $request->input('identifier');

    $crudArray = CrudCollection::getCrudByIdentifier($identifier);

    if (! $crudArray) {
        abort(404);
    }

    $crudClass = $crudArray['crud'];

    $crud = $crudClass::make();

    Validator::make(
        $request->all(),
        $crud->execute(
            new LaravelValidationRulesAction
        )->toArray(),
        [],
        $crud->execute(
            new LaravelValidationLabelsAction
        )->toArray(),

    )
        ->validate();

    return redirect()
        ->back()
        ->with('success_'.$crudClass::IDENTIFIER, 'All good 👍');
})->name('cruds.store');
