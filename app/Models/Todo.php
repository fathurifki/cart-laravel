<?php

namespace App\Models;

class Todo {
    public $id;
    public $title;
    public $description;
    public $completed;
    public $created_at;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->title = $data['title'] ?? '';
        $this->description = $data['description'] ?? null;
        $this->completed = $data['completed'] ?? false;
        $this->created_at = $data['created_at'] ?? now();
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'completed' => $this->completed,
            'created_at' => $this->created_at
        ];
    }
}