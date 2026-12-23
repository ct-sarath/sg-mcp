<?php

declare(strict_types=1);

class ApiTools
{
    private const BASE_URL = 'https://jsonplaceholder.typicode.com';

    private static function makeRequest(string $endpoint): array
    {
        $url = self::BASE_URL . $endpoint;

        $curl = curl_init($url);

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($curl);

        if ($response === false) {
            $error = curl_error($curl);

            throw new RuntimeException("API request failed: " . $error);
        }

        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new RuntimeException(
                "External API returned HTTP " . $statusCode
            );
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException("Invalid JSON response.");
        }

        return $data;
    }

    public static function getPosts(): array
    {
        return self::makeRequest('/posts');
    }

    public static function getPost(int $id): array
    {
        if ($id < 1 || $id > 100) {
            throw new InvalidArgumentException("Post ID must be between 1 and 100.");
        }

        return self::makeRequest('/posts/' . $id);
    }

    public static function getUsers(): array
    {
        return self::makeRequest('/users');
    }

    public static function getUser(int $id): array
    {
        if ($id < 1 || $id > 10) {
            throw new InvalidArgumentException("User ID must be between 1 and 10.");
        }

        return self::makeRequest('/users/' . $id);
    }

    public static function getUserPosts(int $id): array
    {
        if ($id < 1 || $id > 10) {
            throw new InvalidArgumentException("User ID must be between 1 and 10.");
        }

        return self::makeRequest("/posts?userId=$id");
    }

    public static function getComments(int $postId): array
    {
        if ($postId < 1 || $postId > 100) {
            throw new InvalidArgumentException("Post ID must be between 1 and 100.");
        }

        return self::makeRequest('/comments?postId=' . $postId);
    }
}