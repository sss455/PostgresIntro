<?php
class Errors
{
    private $messages = [];
    private $start_tag = '<div class="error">';
    private $end_tag = '</div>';

    public function __construct(string $start_tag = null, string $end_tag = null)
    {
        if (isset($start_tag)) {
            $this->start_tag = $start_tag;
        }
        if (isset($end_tag)) {
            $this->end_tag = $end_tag;
        }
    }

    public function set($key, string $message = null)
    {
        if (!is_null($message)) {
            $this->messages[$key][] = $message;
        } else {
            if (array_key_exists($key, $this->messages)) {
                unset($this->messages[$key]);
            }
        }
    }

    public function exist($key = null)
    {
        return $this->getCore($key, false) ? true : false;
    }

    public function echo($key = null, bool $unset = true)
    {
        $messages = $this->getCore($key, true);
        if ($messages) {
            foreach ($messages as $each) {
                echo $this->start_tag . $each . $this->end_tag . PHP_EOL;
            }
        }
    }

    private function getCore($key = null, bool $unset = true)
    {
        $ret = [];
        if (is_null($key)) {
            foreach ($this->messages as $each) {
                $ret = array_merge($ret, $each);
            }
            if ($unset) {
                $this->messages = [];
            }
        } else {
            if (isset($this->messages[$key])) {
                $ret = $this->messages[$key];
                if ($unset) {
                    unset($this->messages[$key]);
                }
            }
        }
        return $ret;
    }
}
