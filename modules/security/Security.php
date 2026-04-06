<?php
/**
 * Security access control class for managing scenario-based authorization.
 * Routes authorization requests to appropriate modules with token validation.
 * Provides centralized access control with configurable security scenarios.
 */
class Security extends Trongate {
    
    /**
     * Class constructor.
     *
     * Prevents direct URL access to the security module while allowing
     * internal security checks via application code.
     *
     * @param string|null $module_name The module name (auto-provided by framework)
     */
    public function __construct(?string $module_name = null) {
        parent::__construct($module_name);
        $this->module('administrators');
        block_url($this->module_name);
    }
    
    /**
     * Ensure the current user has appropriate access permissions.
     * 
     * @return string|null The authentication token if access is granted, null otherwise
     */
    public function make_sure_allowed(): ?string {
        block_url('administrators/make_sure_allowed');
        $token = $this->tokens->attempt_get_valid_token(1);

        // Handle API/MX requests
        if (from_mx() === true) {
            http_response_code($token ? 200 : 401);
            echo $token ?: '';
            die();
        }

        // Handle web requests with no valid token
        if ($token === false) {
            if (ENV === 'dev') {
                // DEV: Auto-login as first active user (bypass authentication for development)
                $user_obj = $this->administrators->model->get_any_active_user();
                
                if ($user_obj !== false) {
                    $this->administrators->model->log_user_in($user_obj->username, 1);
                    $token = $this->tokens->attempt_get_valid_token(1);
                } else {
                    http_response_code(500);
                    die('No active users found in database');
                }
            } else {
                // PROD: Redirect to the administrators login page.
                // NOTE: We use a hardcoded path here because $this->login_url is a
                // *private* property of the Administrators class and is not accessible
                // here. Using $this->login_url would resolve to null, causing a redirect
                // to BASE_URL which simply reloads the default module — an invisible loop.
                $login_path = isset($this->administrators->secret_login_segment)
                    ? $this->administrators->secret_login_segment
                    : 'administrators/login';

                redirect($login_path);
            }
        }

        return $token;
    }
}