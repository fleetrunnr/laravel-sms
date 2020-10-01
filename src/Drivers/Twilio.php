<?php

namespace Joinjit\LaravelSMS\Drivers;

use Joinjit\LaravelSMS\Contracts\Driver;
use Joinjit\LaravelSMS\Exceptions\DriverNotConfiguredException;
use Twilio\Exceptions\ConfigurationException;
use Twilio\Exceptions\TwilioException;
use Twilio\Rest\Client;

class Twilio implements Driver
{
    /**
     * The Twilio Client.
     *
     * @var Client
     */
    protected $client;

    /**
     * Create a new driver instance.
     *
     * @param array $config
     *
     * @return void
     * @throws ConfigurationException
     * @throws DriverNotConfiguredException
     */
    public function __construct(array $config)
    {
        // Check if driver is configured
        if(!array_key_exists('account_id', $config) || !array_key_exists('api_token', $config) || is_null($config['account_id']) || is_null($config['api_token'])) {
            throw new DriverNotConfiguredException();
        }

        // Initialize the client
        $this->client = new Client($config['account_id'], $config['api_token']);
    }

    /**
     * Send the SMS.
     *
     * @param String $to
     * @param String $from
     * @param String $message
     *
     * @return boolean
     * @throws TwilioException
     */
    public function sendRequest(String $to, String $from, String $message): bool
    {
        if(!config('sms.mock')) {
            // Create the message
            $this->client->messages->create($to, [
                'from' => $from,
                'body' => $message
            ]);
        }

        return true;
    }

    /**
     * Get the Sender ID.
     *
     * @return String
     */
    public function getSender(): String
    {
        return config('sms.drivers.twilio.sender_id') ?: config('sms.defaults.sender_id');
    }

    /**
     * Get the driver name.
     *
     * @return String
     */
    public function getName(): String
    {
        return 'Twilio';
    }
}