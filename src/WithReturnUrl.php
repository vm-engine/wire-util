<?php

declare(strict_types=1);

namespace VmEngine\WireUtil;

use Livewire\Attributes\Url;

/**
 * "Back to where I came from" for Livewire forms: link to the form with ?back=<url> and call
 * redirectBack() after saving. Only same-origin targets are followed; anything else, or no
 * ?back= at all, goes to the default route.
 */
trait WithReturnUrl
{
    #[Url(as: 'back')]
    public string $backUrl = '';

    /**
     * @param  array<string, mixed>  $parameters
     */
    protected function redirectBack(string $defaultRoute, array $parameters = []): void
    {
        if ($this->backUrl && $this->isSafeReturnUrl($this->backUrl)) {
            $this->redirect($this->backUrl, navigate: true);

            return;
        }

        $this->redirectRoute($defaultRoute, $parameters, navigate: true);
    }

    /**
     * A same-origin relative path, or an absolute URL with the app's scheme, host and port.
     * Rejects //host, control characters and whitespace (browsers strip tab/CR/LF, turning
     * "/\t/evil.test" into "//evil.test") and any backslash: browsers read \ as / in http(s)
     * URLs, so "/\evil.test" and "http://evil.test\@app.test" leave the site while parse_url()
     * sees a path or the app's host. A real URL carries a backslash as %5C.
     */
    private function isSafeReturnUrl(string $url): bool
    {
        if ($url === '' || preg_match('/[\x00-\x20\x7f\\\\]/', $url) === 1) {
            return false;
        }

        if (preg_match('#^/(?!/)#', $url) === 1) {
            return true;
        }

        $target = parse_url($url);
        $app = parse_url(url('/'));

        if ($target === false || $app === false) {
            return false;
        }

        return ($target['scheme'] ?? null) === ($app['scheme'] ?? null)
            && ($target['host'] ?? null) === ($app['host'] ?? null)
            && ($target['port'] ?? null) === ($app['port'] ?? null);
    }
}
