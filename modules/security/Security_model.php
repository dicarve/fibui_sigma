<?php
class Security_model extends Model {
    private int $max_failed_attempts = 3;
    private int $block_time_seconds = 900; // Fifteen minutes
    private int $min_block_timestamp = 1000; // Threshold for "active" blocks

	/**
	 * Fetch any active user.
	 *
	 * @return object|false Returns user object if found, false otherwise
	 */
	public function get_any_active_user(): object|false {
	    $sql = "SELECT * FROM administrators WHERE active = 1 ORDER BY id LIMIT 1";
	    $rows = $this->db->query_bind($sql, [], 'object');
	    return !empty($rows) ? $rows[0] : false;
	}

	/**
	 * Reset expired login blocks by clearing failed login counters.
	 * 
	 * Finds records with active but expired login blocks (login_blocked_until > min threshold 
	 * AND < current time) and resets their failed login tracking fields.
	 * 
	 * @return void
	 */
	public function remove_expired_restrictions(): void {
	    $params['current_time'] = time();
	    $params['min_timestamp'] = $this->min_block_timestamp;
	    
	    $sql = 'SELECT * FROM administrators 
	            WHERE login_blocked_until > :min_timestamp 
	            AND login_blocked_until < :current_time';
	    
	    $rows = $this->db->query_bind($sql, $params, 'object');

	    $data = [
	        'failed_login_attempts' => 0,
	        'last_failed_attempt' => 0,
	        'login_blocked_until' => 0,
	        'failed_login_ip' => ''
	    ];

	    foreach($rows as $row) {
	        $update_id = (int) $row->id;
	        $this->db->update($update_id, $data, $this->table_name);
	    }
	}

	/**
	 * Determines if a login attempt is allowed for a given username or IP address.
	 *
	 * This function checks if the specified username (if provided) or the
	 * current IP address has exceeded the maximum number of failed login
	 * attempts and is temporarily blocked.
	 *
	 * @param string|null $username Optional. The username to check against. Defaults to null.
	 *
	 * @return bool Returns true if the login attempt is allowed; false if blocked.
	 */
	public function is_login_attempt_allowed(?string $username = null): bool {
	    $params = [
	        'failed_login_ip' => ip_address(),
	        'current_time' => time(),
	        'max_attempts' => $this->max_failed_attempts
	    ];
	    
	    if ($username !== null) {
	        $params['username'] = $username;
	        $sql = 'SELECT * FROM administrators 
	            WHERE (username = :username OR failed_login_ip = :failed_login_ip)
	            AND failed_login_attempts >= :max_attempts
	            AND login_blocked_until > :current_time';
	    } else {
	        $sql = 'SELECT * FROM administrators 
	            WHERE failed_login_ip = :failed_login_ip
	            AND failed_login_attempts >= :max_attempts
	            AND login_blocked_until > :current_time';
	    }
	    
	    $rows = $this->db->query_bind($sql, $params, 'object');
	    return empty($rows);
	}

	/**
	 * Increment failed login attempt counter for a user.

	 * @param string $username The username that failed authentication
	 * @return bool Returns true if user should be blocked, false otherwise
	 */
	public function increment_failed_login_attempts(string $username): bool {
	    $user_record = $this->find_one('username', $username);
	    
	    if ($user_record === false) {
	        return false; // User doesn't exist - no action needed
	    }
	    
	    $failed_login_attempts = (int) $user_record->failed_login_attempts;
	    
	    $data = [
	        'failed_login_attempts' => $failed_login_attempts + 1,
	        'last_failed_attempt' => time(),
	        'failed_login_ip' => ip_address()
	    ];
	    
	    // Check if user should be blocked
	    $should_block = ($data['failed_login_attempts'] >= $this->max_failed_attempts);
	    
	    if ($should_block) {
	        $data['login_blocked_until'] = time() + $this->block_time_seconds;
	    }
	    
	    $update_id = (int) $user_record->id;
	    $this->db->update($update_id, $data, $this->table_name);
	    
	    return $should_block;
	}     
}