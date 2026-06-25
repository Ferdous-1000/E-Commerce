<?php
/*
 * Pages Controller
 * Coordinates basic static informational layouts & dashboard landings
 */
class PagesController extends Controller {

    public function __construct() {
        // Core models can be instantiated here if landing widgets need statistical records
    }

    // Default route destination method (e.g., /pages/index or root landing URL)
    public function index() {
        $data = [
            'title' => 'Welcome to MyShop',
            'description' => 'A lightweight, high-performance MVC marketplace solution.'
        ];

        // Render the home landing page template layout
        $this->view('pages/index', $data);
    }

    // Informational Contact Page Route Layout
    public function contact() {
        $data = [
            'title' => 'Contact Us',
            'description' => 'Have questions? Drop us a line and our support agents will respond shortly.'
        ];
        
        $this->view('pages/contact', $data);
    }
}