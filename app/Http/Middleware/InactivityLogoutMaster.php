<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class InactivityLogoutMaster
{
    /**
     * Handle an incoming request and inject inactivity logout script if necessary.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // Check if the response is an instance of view or HTML content
        if ($this->isViewResponse($response) && Auth::check() && $this->isAddonActivated()) {
            // Get user-specific settings for auto logout
            $auto_timeout = $this->getUserSetting('autologout_timeout_limite_', 60);
            $popup_show = $this->getUserSetting('autologout_reminder_popup_in_second_', 10);

            // Inject the script before the closing body tag
            $content = $this->injectScript($response->getContent(), $auto_timeout, $popup_show);
            $response->setContent($content);
        }

        return $response;
    }

    /**
     * Check if the response is a view response.
     *
     * @param  mixed  $response
     * @return bool
     */
    protected function isViewResponse($response)
    {
        return $response instanceof \Illuminate\Http\Response;
    }

    /**
     * Check if the Inactivity Logout Master addon is activated.
     *
     * @return bool
     */
    protected function isAddonActivated()
    {
        return addon_is_activated('inactivity_logout_master');
    }

    /**
     * Get user-specific settings with a fallback default value.
     *
     * @param  string  $keyPrefix
     * @param  mixed  $default
     * @return mixed
     */
    protected function getUserSetting($keyPrefix, $default)
    {
        return get_setting($keyPrefix . Auth::user()->id, $default);
    }

    /**
     * Inject the necessary scripts into the response content.
     *
     * @param  string  $content
     * @param  int  $auto_timeout
     * @param  int  $popup_show
     * @return string
     */
    protected function injectScript($content, $auto_timeout, $popup_show)
    {
        $script = '
            <script>
                var auto_timeout = ' . $auto_timeout . ',
                    popup_show = ' . $popup_show . ';
            </script>
            <script src="' . static_asset('assets/js/inactivity-logout-master.js') . '"></script>
        ';

        return str_replace('</body>', $script . '</body>', $content);
    }
}
