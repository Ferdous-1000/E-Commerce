<?php
/*
 * Product Model Layer
 * Manages marketplace inventory filtering, searching, detail mappings, and row counts
 */
class ProductModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Retrieve Paginated, Filtered, and Keyword Searched Inventory Lists
    public function getProductsPaginated($offset, $limit, $search = '', $categorySlug = '') {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        
        // Append dynamic parameter tokens if criteria exist
        if (!empty($search)) {
            $sql .= " AND (p.name LIKE :search OR p.description LIKE :search)";
        }
        if (!empty($categorySlug)) {
            $sql .= " AND c.slug = :category_slug";
        }

        // Apply spatial tracking offset bounds
        $sql .= " ORDER BY p.created_at DESC LIMIT :offset, :limit";
        
        $this->db->query($sql);

        // Bind evaluation parameters securely
        if (!empty($search)) {
            $this->db->bind(':search', '%' . $search . '%');
        }
        if (!empty($categorySlug)) {
            $this->db->bind(':category_slug', $categorySlug);
        }
        
        // PDO needs integers for structural offsets to pass check metrics
        $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    // Evaluate matching entry counts to populate pagination calculation matrices
    public function getTotalProductsCount($search = '', $categorySlug = '') {
        $sql = "SELECT COUNT(p.id) as total 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";

        if (!empty($search)) {
            $sql .= " AND (p.name LIKE :search OR p.description LIKE :search)";
        }
        if (!empty($categorySlug)) {
            $sql .= " AND c.slug = :category_slug";
        }

        $this->db->query($sql);

        if (!empty($search)) {
            $this->db->bind(':search', '%' . $search . '%');
        }
        if (!empty($categorySlug)) {
            $this->db->bind(':category_slug', $categorySlug);
        }

        $row = $this->db->single();
        return $row->total;
    }

    // Look up full properties for a singular item via its URL slug parameter
    public function getProductBySlug($slug) {
        $this->db->query("SELECT p.*, c.name as category_name 
                          FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.slug = :slug");
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    // Fetch the list of system categories to feed layout filters
    public function getCategories() {
        $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $this->db->resultSet();
    }
}