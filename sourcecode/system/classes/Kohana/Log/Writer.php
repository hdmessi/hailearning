<?php

defined('SYSPATH') OR die('No direct script access.');

/**
 * Log writer abstract class. All [Log] writers must extend this class.
 *
 * @package    Kohana
 * @category   Logging
 * @author     Kohana Team
 * @copyright  (c) 2008-2012 Kohana Team
 * @license    http://kohanaframework.org/license
 */
abstract class Kohana_Log_Writer {

    /**
     * @var  string  timestamp format for log entries.
     * 
     * Defaults to Date::$timestamp_format
     */
    public static $timestamp;

    /**
     * @var  string  timezone for log entries
     * 
     * Defaults to Date::$timezone, which defaults to date_default_timezone_get()
     */
    public static $timezone;

    /**
     * Numeric log level to string lookup table.
     * @var array 
     */
    protected $_log_levels = array(
        LOG_EMERG => 'EMERGENCY',
        LOG_ALERT => 'ALERT',
        LOG_CRIT => 'CRITICAL',
        LOG_ERR => 'ERROR',
        LOG_WARNING => 'WARNING',
        LOG_NOTICE => 'NOTICE',
        LOG_INFO => 'INFO',
        LOG_DEBUG => 'DEBUG',
    );

    /**
     * @var  int  Level to use for stack traces
     */
    public static $strace_level = LOG_DEBUG;

    /**
     * Write an array of messages.
     *
     *     $writer->write($messages);
     *
     * @param   array   $messages
     * @return  void
     */
    abstract public function write(array $messages);

    /**
     * Allows the writer to have a unique key when stored.
     *
     *     echo $writer;
     *
     * @return  string
     */
    final public function __toString() {
        return spl_object_hash($this);
    }

    public function full_url() {
        if (!isset($_SERVER['SERVER_NAME']) || !isset($_SERVER["SERVER_PROTOCOL"]) || !isset($_SERVER['REQUEST_URI']) || !isset($_SERVER["SERVER_PORT"])) {
            return "";
        }
//        $s = empty($_SERVER["HTTPS"]) ? '' : ($_SERVER["HTTPS"] == "on") ? "s" : "";
        if(empty($_SERVER["HTTPS"]))
        {
            $s = '';
        }else if($_SERVER["HTTPS"] == "on"){
            $s = 's';
        }else{
             $s = '';
        }
        $sp = strtolower($_SERVER["SERVER_PROTOCOL"]);
        $protocol = substr($sp, 0, strpos($sp, "/")) . $s;
        $port = ($_SERVER["SERVER_PORT"] == "80") ? "" : (":" . $_SERVER["SERVER_PORT"]);
        return $protocol . "://" . $_SERVER['SERVER_NAME'] . $port . $_SERVER['REQUEST_URI'];
    }

    /**
     * Formats a log entry.
     * 
     * @param   array   $message
     * @param   string  $format
     * @return  string
     */
    public function format_message(array $message, $format = "time --- level: body in file:line") {
        $message['time'] = Date::formatted_time('@' . $message['time'], Log_Writer::$timestamp, Log_Writer::$timezone, TRUE);
        $message['level'] = $this->_log_levels[$message['level']];

        // FIX: $message should consist of an array of strings
        $message = array_filter($message, 'is_string');

        $string = strtr($format, $message);
        $string = strtr($format, array_filter($message, 'is_scalar'));

        if (isset($message['additional']['exception'])) {
            $message['body'] = $message['additional']['exception']->getTraceAsString();
            $message['level'] = $this->_log_levels[Log_Writer::$strace_level];

            $string .= PHP_EOL . strtr($format, $message);
            $string .= PHP_EOL . strtr($format, array_filter($message, 'is_scalar'));
        }

        return $string;

        $message['time'] = Date::formatted_time('@' . $message['time'], Log_Writer::$timestamp, Log_Writer::$timezone, TRUE);
        $message['level'] = $this->_log_levels[$message['level']];

        $string = strtr($format, $message);

        if (isset($message['additional']['exception'])) {
            // Re-use as much as possible, just resetting the body to the trace
            $message['body'] = $message['additional']['exception']->getTraceAsString();
            $message['level'] = $this->_log_levels[Log_Writer::$strace_level];

            $string .= PHP_EOL . strtr($format, $message);
        }
        try {
            if ($message['level'] == 'ERROR' || $message['level'] == 'CRITICAL' || $message['level'] == 'DEBUG' || $message['level'] == 'EMERGENCY') {
                // Send mail
                /* $from = 'cs@nahi.com.vn';
                  $to = array('errorlogs@nahi.com.vn');
                  $mail = new Email();
                  $mail->from($from);
                  $mail->to($to);
                  $mail->subject("LOGS " . $message['level'] . ": " . $this->full_url());
                  $mail->message($string);
                  $mail->send(); */
            }
        } catch (Exception $e) {
            
        }


        return $string;
    }

}

// End Kohana_Log_Writer
