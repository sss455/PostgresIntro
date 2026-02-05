<?php
class Template
{
    private $path;
    private $attributes;

    public function __construct(string $path, array $attributes = [])
    {
        $this->path = $path;
        $this->attributes = $attributes;
    }

    public function render(string $template, array $data = [])
    {
        $data = array_merge($this->attributes, $data);
        extract($data);
        include $this->path .  DIRECTORY_SEPARATOR . $template;
    }

}
