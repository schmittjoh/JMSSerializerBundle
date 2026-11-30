<?php declare(strict_types=1);

namespace JMS\SerializerBundle\Debug;

use JMS\Serializer\EventDispatcher\Event;

/**
 * @internal
 */
final class RunsListener
{
    private $runs = [];

    public function saveRunInfo(Event $event)
    {
        $context = $event->getContext();
        if (!isset($this->runs[$context->getDirection()][spl_object_id($context)])) {
            $this->runs[$context->getDirection()][spl_object_id($context)] = [
                'type' => $event->getType()
            ];
        }
    }

    public function getRuns(): array
    {
        return $this->runs;
    }
}
