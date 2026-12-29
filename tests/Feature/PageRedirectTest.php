<?php

namespace Tests\Feature;

use App\Models\Language;
use App\Models\Page;
use App\Models\User;
use App\Nova\Templates\LandingPageTemplate;
use App\Support\AdminCookie;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PageRedirectTest extends TestCase
{
    // The tests run on the local database, so anything they write is rolled back.
    use DatabaseTransactions;

    private Page $page;

    private string $url;

    protected function setUp(): void
    {
        parent::setUp();

        $language = Language::firstOrFail();
        $this->page = Page::factory()->make([
            'template' => LandingPageTemplate::class,
            'content' => '[]',
            'redirect' => '/sign-up',
        ]);
        $this->page->forceFill(['slug' => 'redirect-test', 'language_id' => $language->id])->save();

        $host = parse_url(config('app.url'), PHP_URL_HOST);
        $this->url = "https://{$language->slug}.{$host}/redirect-test";
    }

    private function admin(bool $enabled = true): User
    {
        $user = User::factory()->make();
        $user->forceFill(['enable_login' => $enabled, 'slug' => 'redirect-test-admin'])->save();

        return $user;
    }

    public function test_visitors_are_redirected_even_with_the_skip_parameter(): void
    {
        $this->get($this->url)->assertRedirect('/sign-up');
        $this->get($this->url.'?skip_redirect=1')->assertRedirect('/sign-up');
    }

    public function test_admins_choose_whether_to_follow_the_redirect(): void
    {
        $this->withCookie(AdminCookie::NAME, (string) $this->admin()->id);

        $this->get($this->url)
            ->assertOk()
            ->assertViewIs('redirect-choice')
            ->assertSee('/sign-up')
            ->assertSee('skip_redirect=1');

        $this->get($this->url.'?skip_redirect=1')->assertOk()->assertViewIs('templates.landing-page');
    }

    public function test_users_whose_login_is_disabled_are_redirected(): void
    {
        $this->withCookie(AdminCookie::NAME, (string) $this->admin(false)->id)
            ->get($this->url)
            ->assertRedirect('/sign-up');
    }

    public function test_the_preview_link_still_depends_on_the_override_setting(): void
    {
        $preview = $this->url.'?preview='.dechex($this->page->id * 4001);

        $this->get($preview)->assertRedirect('/sign-up');

        $this->page->update(['redirect_override_enabled' => true]);
        $this->get($preview)->assertOk()->assertViewIs('templates.landing-page');
    }

    public function test_using_nova_sets_the_cookie_for_all_subdomains_and_logging_out_clears_it(): void
    {
        $admin = $this->admin();
        $nova = rtrim(config('app.url'), '/').'/nova';

        $cookie = $this->actingAs($admin)
            ->get("$nova/resources/pages")
            ->assertOk()
            ->assertCookie(AdminCookie::NAME, (string) $admin->id)
            ->getCookie(AdminCookie::NAME);
        $this->assertSame(parse_url(config('app.url'), PHP_URL_HOST), $cookie->getDomain());

        $this->post("$nova/logout")->assertCookieExpired(AdminCookie::NAME);
        $this->assertFalse(Auth::check());
    }
}
