<?php
class Kegiatan_model extends Model {

    private string $table_name = 'kegiatan';

	/**
	 * Find a single record based on a column value.
	 *
	 * @param string $column The column name to match
	 * @param mixed $value The value to match
	 * @return object|false Returns record object if found, false otherwise
	 */
	private function find_one(string $column, $value): object|false {
	    $sql = "SELECT * FROM {$this->table_name} WHERE {$column} = :{$column} LIMIT 1";
	    $params = [$column => $value];
	    
	    $rows = $this->db->query_bind($sql, $params, 'object');
	    return !empty($rows) ? $rows[0] : false;
	}

    /**
     * Get data from database for a specific record
     * 
     * Retrieves a single record by ID and prepares it for form display.
     * Returns false if record not found.
     * 
     * @param int $record_id The record ID to fetch
     * @return array<string, mixed>|false Record data formatted for form display
     *                                    Returns false if record not found
     */
    public function get_data_from_db(int $record_id): array|false {
        $record = $this->find_one('id', $record_id);
        
        if ($record === false) {
            return false;
        }
        
        return (array) $record;
    }

	/**
	 * Update a record in the database.
	 * 
	 * @param int $update_id The ID of the record to update
	 * @param array $data The data to update
	 * @return bool True if successful
	 */
	public function update(int $update_id, array $data): bool {
	    return $this->db->update($update_id, $data, $this->table_name);
	}

    /**
     * Retrieve a paginated set of records from the database table.
     *
     * @param int $limit  Number of records to return.
     * @param int $offset Number of records to skip.
     *
     * @return array<object>  Array of record objects.
     */
	public function get_all_paginated(int $limit, int $offset): array {
        $sql = "SELECT * FROM {$this->table_name} ORDER BY id LIMIT :limit OFFSET :offset";
        $params = [
            'limit' => $limit,
            'offset' => $offset
        ];
        return $this->db->query_bind($sql, $params, 'object');
	}

    /**
     * Prepare multiple records for display in list views.
     *
     * @param array<object> $rows
     *
     * @return array<object>
     */
    public function prepare_records_for_display(array $rows): array {
        $prepared = [];

        foreach ($rows as $row) {
            $prepared[] = (object) $this->prepare_for_display((array) $row);
        }

        return $prepared;
    }

    /**
     * Prepare a single record for display.
     *
     * Adds derived, human-readable values without mutating raw data.
     *
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    public function prepare_for_display(array $data): array {
        return $data;
    }

    /**
     * Count all records in the database table.
     *
     * @return int  Total number of records.
     */
    public function count_all(): int {
        return $this->db->count($this->table_name);
    }

    /**
     * Retrieve a paginated set of records from the database table with optional search criteria.
     *
     * @param array $search_criteria
     * @param int $limit  Number of records to return.
     * @param int $offset Number of records to skip.
     *
     * @return array<object>  Array of record objects.
     */
    public function get_filtered_paginated(array $search_criteria, int $limit, int $offset): array {
        $sql = "SELECT * FROM {$this->table_name}";
        $params = [];
        
        $where_clauses = [];
        foreach ($search_criteria as $column => $value) {
            if ($value !== null && $value !== '') {
                if ($column === 'nama_kegiatan' || $column === 'nama_organisasi') {
                    $where_clauses[] = "{$column} LIKE :{$column}";
                    $params[$column] = '%' . $value . '%';
                } else {
                    $where_clauses[] = "{$column} = :{$column}";
                    $params[$column] = $value;
                }
            }
        }
        
        if (!empty($where_clauses)) {
            $sql .= " WHERE " . implode(" AND ", $where_clauses);
        }
        
        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $params['limit'] = $limit;
        $params['offset'] = $offset;
        
        return $this->db->query_bind($sql, $params, 'object');
    }

    /**
     * Count records in the database table with optional search criteria.
     * 
     * @param array $search_criteria
     * @return int  Total number of records.
     */
    public function count_filtered(array $search_criteria): int {
        $sql = "SELECT COUNT(*) as count FROM {$this->table_name}";
        $params = [];
        
        $where_clauses = [];
        foreach ($search_criteria as $column => $value) {
            if ($value !== null && $value !== '') {
                if ($column === 'nama_kegiatan' || $column === 'nama_organisasi') {
                    $where_clauses[] = "{$column} LIKE :{$column}";
                    $params[$column] = '%' . $value . '%';
                } else {
                    $where_clauses[] = "{$column} = :{$column}";
                    $params[$column] = $value;
                }
            }
        }
        
        if (!empty($where_clauses)) {
            $sql .= " WHERE " . implode(" AND ", $where_clauses);
        }
        
        $rows = $this->db->query_bind($sql, $params, 'object');
        return (int) $rows[0]->count;
    }

	/**
	 * Create a new record with associated user account.
	 * 
	 * This method performs a two-step creation process:
	 * 1. First creates a record in the 'users' table to establish a user ID
	 * 2. Then creates a record in the main table with the foreign key reference
	 * 
	 * @param array $data Record data including username, password, etc.
	 * @return int Returns the ID of the newly created record
	 */
	public function create_new_record(array $data): int {
	    
	    $new_record_id = $this->db->insert($data, $this->table_name);
	    return $new_record_id;
	}

	/**
	 * Delete a record and its associated user account.
	 * 
	 * This method performs a two-step deletion process:
	 * 1. First deletes the record from the main table
	 * 2. Then deletes the associated record from 'users' table
	 * 
	 * @param int $update_id The ID of the record to delete
	 * @return bool True if successful
	 */
	public function delete_record(int $update_id): bool {
	    // Get foreign key before deletion
	    $sql = "SELECT * FROM {$this->table_name} WHERE id = :id";
	    $params['id'] = $update_id;
	    $rows = $this->db->query_bind($sql, $params, 'object');
	    
	    if (empty($rows)) {
	        return false;
	    }
	    
	    // Delete from main table
	    $this->db->delete($update_id, $this->table_name);
	    
	    return true;
	}
}