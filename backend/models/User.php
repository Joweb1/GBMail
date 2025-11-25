<?php

namespace GBMail\Models;

use MongoDB\BSON\ObjectId;

class User
{
    public ?ObjectId $_id;
    public string $email;
    public string $google_email;
    public ?string $google_refresh_token;
    public string $name;
    public \DateTime $createdAt;

    public function __construct(
        string $email,
        string $google_email,
        string $name,
        ?string $google_refresh_token = null,
        ?ObjectId $_id = null,
        ?\DateTime $createdAt = null
    ) {
        $this->email = $email;
        $this->google_email = $google_email;
        $this->name = $name;
        $this->google_refresh_token = $google_refresh_token;
        $this->_id = $_id ?? new ObjectId();
        $this->createdAt = $createdAt ?? new \DateTime();
    }
}
