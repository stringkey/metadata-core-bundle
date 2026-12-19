<?php

namespace Stringkey\MetadataCoreBundle\Event;

/**
 * Events dispatched by the EntityService, the PRE_ events before the change is persisted, the POST_ events after the
 * flush. Listeners receive an EntityEvent and can filter on the class or interface of its entity.
 */
final class EntityEvents
{
    public const string PRE_CREATE = 'stringkey.entity.pre_create';
    public const string POST_CREATE = 'stringkey.entity.post_create';
    public const string PRE_UPDATE = 'stringkey.entity.pre_update';
    public const string POST_UPDATE = 'stringkey.entity.post_update';
    public const string PRE_DELETE = 'stringkey.entity.pre_delete';
    public const string POST_DELETE = 'stringkey.entity.post_delete';
}
