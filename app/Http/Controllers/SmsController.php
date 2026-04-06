<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Zenoph\Notify\Request\SMSRequest;
use Zenoph\Notify\Request\NotifyRequest;
use Zenoph\Notify\Request\AuthRequest;
use Zenoph\Notify\Request\CreditBalanceRequest;
use Zenoph\Notify\Enums\AuthModel;
use Zenoph\Notify\Enums\SMSType;
use Zenoph\Notify\Exceptions\RequestException;
use Zenoph\Notify\Utils\MessageUtil;
use Zenoph\Notify\Utils\PhoneUtil;
use Zenoph\Notify\Utils\RequestUtil;
use Zenoph\Notify\Store\AuthProfile;
use Zenoph\Notify\Store\ComposerDestination;
use Zenoph\Notify\Store\MessageDestination;
use Zenoph\Notify\Store\MoUSSDData;
use Zenoph\Notify\Store\PersonalisedValues;
use Zenoph\Notify\Store\UserData;
use Zenoph\Notify\Compose\ISchedule;
use Zenoph\Notify\Request\IMessageRequest;
use Zenoph\Notify\Build\Writer\DataWriter;
use Zenoph\Notify\Build\Writer\IDataWriter;
use Zenoph\Notify\Build\Writer\KeyValueDataWriter;
use Zenoph\Notify\Build\Writer\MultiPartDataWriter;
use Zenoph\Notify\Build\Writer\UrlEncodedDataWriter;
use Zenoph\Notify\Build\Writer\XmlDataWriter;

class SmsController extends Controller
{
    // Hardcoded credentials
    private $apiKey = 'd719509872b627e68658f28258e9a7a220869880e739aa1c55109cb01155786b';
    private $senderId = 'ST-MARTINS';
    private $apiHost = 'api.smsonlinegh.com';

    public function __construct()
    {
        $this->loadZenophDependencies();
    }

    protected function loadZenophDependencies()
    {
        $zenophBase = base_path('vendor/Zenoph/Notify/');
        
        if (!is_dir($zenophBase)) {
            throw new \RuntimeException("Zenoph Notify package not found at: {$zenophBase}");
        }

        $files = [
            // 1. Enums
            'Enums/AuthModel.php',
            'Enums/ContentType.php',
            'Enums/DestinationMode.php',
            'Enums/DestinationStatus.php',
            'Enums/DestinationValidation.php',
            'Enums/HTTPCode.php',
            'Enums/MessageCategory.php',
            'Enums/NumberAddInfo.php',
            'Enums/RequestHandshake.php',
            'Enums/SMSType.php',
            
            // 2. Utils
            'Utils/RequestUtil.php',
            'Utils/MessageUtil.php',
            'Utils/PhoneUtil.php',
            
            // 3. Core Response classes
            'Response/APIResponse.php',
            'Response/AuthResponse.php',
            'Response/CreditBalanceResponse.php',
            'Response/MessageResponse.php',
            'Response/USSDResponse.php',
            
            // 4. Writer interfaces and implementations
            'Build/Writer/IDataWriter.php',
            'Build/Writer/DataWriter.php',
            'Build/Writer/KeyValueDataWriter.php',
            'Build/Writer/MultiPartDataWriter.php',
            'Build/Writer/UrlEncodedDataWriter.php',
            'Build/Writer/XmlDataWriter.php',
            
            // 5. Reader implementations
            'Build/Reader/MessageDestinationsReader.php',
            'Build/Reader/MessagePropertiesReader.php',
            'Build/Reader/MessageReportReader.php',
            
            // 6. Compose interfaces
            'Compose/IComposer.php',
            'Compose/IMessageComposer.php',
            'Compose/ISMSComposer.php',
            'Compose/ISchedule.php',
            'Compose/IVoiceComposer.php',
            
            // 7. Request interfaces
            'Request/IMessageRequest.php',
            
            // 8. Collections
            'Collections/ObjectStorage.php',
            'Collections/IterableCollection.php',
            'Collections/DataList.php',
            'Collections/ComposerDestinationsList.php',
            'Collections/MessageComposerList.php',
            'Collections/MessageDestinationsList.php',
            'Collections/PersonalisedValuesList.php',
            'Collections/USSDOptionsList.php',
            
            // 9. Store classes
            'Store/UserData.php',
            'Store/AuthProfile.php',
            'Store/ComposerDestination.php',
            'Store/MessageDestination.php',
            'Store/MoUSSDData.php',
            'Store/PersonalisedValues.php',
            
            // 10. Compose implementations
            'Compose/Composer.php',
            'Compose/MessageComposer.php',
            'Compose/SMSComposer.php',
            'Compose/Schedule.php',
            'Compose/VoiceComposer.php',
            
            // 11. Core requests
            'Request/NotifyRequest.php',
            'Request/AuthRequest.php',
            'Request/ComposeRequest.php',
            'Request/CreditBalanceRequest.php',
            'Request/DestinationsDeliveryRequest.php',
            'Request/MessageRequest.php',
            'Request/MessageDeliveryRequest.php',
            'Request/RequestException.php',
            'Request/ScheduledMessageRequest.php',
            'Request/SMSRequest.php',
            'Request/USSDRequest.php',
            'Request/VoiceRequest.php',
            
            // 12. Report classes
            'Report/MessageReport.php',
            'Report/SMSReport.php',
            'Report/VoiceReport.php'
        ];

        foreach ($files as $file) {
            $path = $zenophBase.$file;
            if (!file_exists($path)) {
                throw new \RuntimeException("Zenoph file not found: {$path}");
            }
            require_once $path;
        }

        $this->verifyCriticalComponents();
    }

    protected function verifyCriticalComponents()
    {
        $required = [
            'Zenoph\Notify\Utils\RequestUtil' => true,
            'Zenoph\Notify\Request\NotifyRequest' => true,
            'Zenoph\Notify\Request\SMSRequest' => true,
            'Zenoph\Notify\Enums\AuthModel' => true,
            'Zenoph\Notify\Compose\ISchedule' => false
        ];

        foreach ($required as $component => $isClass) {
            $exists = $isClass ? class_exists($component) : interface_exists($component);
            if (!$exists) {
                throw new \RuntimeException("Missing critical component: {$component}");
            }
        }
    }

    public function sendSingleSms(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:160',
            'recipients' => 'required|array',
            'recipients.*' => 'required|string'
        ]);

        try {
            $smsRequest = new SMSRequest();
            $smsRequest->setHost($this->apiHost);
            $smsRequest->setAuthModel(AuthModel::API_KEY);
            $smsRequest->setAuthApiKey($this->apiKey);
            $smsRequest->useSecureConnection(true);
            
            $smsRequest->setMessage($validated['message']);
            $smsRequest->setSender($this->senderId);
            $smsRequest->setSMSType(SMSType::GSM_DEFAULT);
            
            foreach ($validated['recipients'] as $phone) {
                if (!PhoneUtil::isValidPhoneNumber($phone)) {
                    throw new \InvalidArgumentException("Invalid phone number: {$phone}");
                }
                $smsRequest->addDestination($phone);
            }
            
            $response = $smsRequest->submit();
            
            return response()->json([
                'success' => true,
                'message' => 'SMS sent successfully',
                'response' => $response
            ]);
            
        } catch (RequestException $ex) {
            return response()->json([
                'success' => false,
                'message' => 'SMS sending failed',
                'error' => $ex->getMessage(),
                'suggestion' => $this->getErrorSuggestion($ex->getRequestHandshake())
            ], 500);
            
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'error' => $ex->getMessage()
            ], 500);
        }
    }

    public function sendMultipleSms(Request $request)
    {
        $validated = $request->validate([
            'messages' => 'required|array',
            'messages.*.message' => 'required|string|max:160',
            'messages.*.recipients' => 'required|array',
            'messages.*.recipients.*' => 'required|string'
        ]);

        try {
            $responses = [];
            $totalRecipients = 0;
            $totalMessages = count($validated['messages']);

            foreach ($validated['messages'] as $messageData) {
                $smsRequest = new SMSRequest();
                $smsRequest->setHost($this->apiHost);
                $smsRequest->setAuthModel(AuthModel::API_KEY);
                $smsRequest->setAuthApiKey($this->apiKey);
                $smsRequest->useSecureConnection(true);
                
                $smsRequest->setMessage($messageData['message']);
                $smsRequest->setSender($this->senderId);
                $smsRequest->setSMSType(SMSType::GSM_DEFAULT);
                
                foreach ($messageData['recipients'] as $phone) {
                    if (!PhoneUtil::isValidPhoneNumber($phone)) {
                        throw new \InvalidArgumentException("Invalid phone number: {$phone}");
                    }
                    $smsRequest->addDestination($phone);
                    $totalRecipients++;
                }
                
                $response = $smsRequest->submit();
                $responses[] = $response;
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Multiple SMS sent successfully',
                'total_messages' => $totalMessages,
                'total_recipients' => $totalRecipients,
                'responses' => $responses
            ]);
            
        } catch (RequestException $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Multiple SMS sending failed',
                'error' => $ex->getMessage(),
                'suggestion' => $this->getErrorSuggestion($ex->getRequestHandshake())
            ], 500);
            
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'error' => $ex->getMessage()
            ], 500);
        }
    }
 
    protected function getErrorSuggestion($handshake)
    {
        switch ($handshake) {
            case RequestHandshake::HSHK_ERR_AUTH_INVALID_ACCOUNT:
                return 'Invalid API credentials. Please verify your API key.';
            case RequestHandshake::HSHK_ERR_AUTH_DISABLED_ACCOUNT:
                return 'Your account is disabled. Contact Zenoph support.';
            case RequestHandshake::HSHK_ERR_AUTH_INSUFFICIENT_CREDIT:
                return 'Insufficient account balance. Please top up.';
            case RequestHandshake::HSHK_ERR_AUTH_INVALID_API_KEY:
                return 'Invalid API key. Please verify your API key configuration.';
            default:
                return 'Authentication failed. Please check your credentials.';
        }
    }

    public function getRemainingBalance()
    {
        try {
            $balanceRequest = new CreditBalanceRequest();
            $balanceRequest->setHost($this->apiHost);
            $balanceRequest->setAuthModel(AuthModel::API_KEY);
            $balanceRequest->setAuthApiKey($this->apiKey);
            $balanceRequest->useSecureConnection(true);
            
            // Get the response object
            $response = $balanceRequest->submit();
            
            // Debugging: Output the class methods for inspection
            error_log("Available methods: " . print_r(get_class_methods($response), true));
            
            // Universal approach to extract balance
            $balance = $this->extractBalanceFromResponse($response);
            
            return response()->json([
                'success' => true,
                'balance' => $balance,
                'units' => 'messages'
            ]);
            
        } catch (RequestException $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to check balance',
                'error' => $ex->getMessage(),
                'suggestion' => $this->getErrorSuggestion($ex->getRequestHandshake())
            ], 500);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'error' => $ex->getMessage()
            ], 500);
        }
    }
    
    protected function extractBalanceFromResponse($response)
    {
        // Method 1: Try common method names
        $methodNames = [
            'getUnitsBalance',
            'getCreditBalance',
            'getBalance',
            'getRemainingBalance',
            'getTotalUnits'
        ];
        
        foreach ($methodNames as $method) {
            if (method_exists($response, $method)) {
                return $response->$method();
            }
        }
        
        // Method 2: Try to access as array
        if (is_iterable($response)) {
            foreach (['balance', 'unitsBalance', 'creditBalance', 'remaining'] as $key) {
                if (isset($response[$key])) {
                    return $response[$key];
                }
            }
        }
        
        // Method 3: Try JSON conversion
        try {
            $data = json_decode(json_encode($response), true);
            foreach (['balance', 'unitsBalance', 'creditBalance', 'remaining'] as $key) {
                if (isset($data[$key])) {
                    return $data[$key];
                }
            }
        } catch (\Exception $e) {
            error_log("JSON conversion failed: " . $e->getMessage());
        }
        
        // Method 4: Last resort - reflection
        try {
            $reflect = new \ReflectionClass($response);
            $props = $reflect->getProperties();
            
            foreach ($props as $prop) {
                $prop->setAccessible(true);
                $value = $prop->getValue($response);
                
                if (is_numeric($value)) {
                    return $value;
                }
            }
        } catch (\Exception $e) {
            error_log("Reflection failed: " . $e->getMessage());
        }
        
        throw new \RuntimeException("Could not determine balance from API response");
    }

    // ... [keep all other methods: sendSingleSms(), sendMultipleSms(), sendPersonalizedSms(), getErrorSuggestion()]

}