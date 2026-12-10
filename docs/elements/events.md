# Element events

## FeatureInfo events

`Mapbender.Element.MbFeatureInfo` emits the following events on `document`:

| Event | Payload | When emitted |
|-------|---------|--------------|
| `mapbender.featureinfo.activate` | `{callback: function(x, y)}` | After FeatureInfo is activated. The callback requests FeatureInfo at map coordinates `x` and `y`. |
| `mapbender.featureinfo.deactivate` | None | After FeatureInfo is deactivated and its results have been cleared. |
| `mapbender.featureinfo.dismiss` | None | When the FeatureInfo popup is closed. This event is only emitted in popup mode and does not deactivate FeatureInfo. |

## Ruler events

`Mapbender.Element.MbRuler` emits lifecycle events on the ruler element. They
bubble to `document`, where `event.target` identifies the originating ruler.

### Events emitted by the ruler

| Event | Payload | When emitted |
|-------|---------|--------------|
| `mapbender.ruler.activate` | Ruler options | After the ruler is activated or its settings are announced. The options include the measurement type and configured drawing styles. |
| `mapbender.ruler.deactivate` | None | When the ruler is deactivated. |

### Events received by the ruler

The ruler listens on `document` for these events while it is active:

| Event | Payload | Behavior |
|-------|---------|----------|
| `mapbender.ruler.reset` | None | Clears the current measurement, segment list and external text. |
| `mapbender.ruler.updateExternalText` | HTML string | Replaces the ruler's external text content. |

## Print events

`Mapbender.Element.MbPrint` uses the following jQuery events to communicate print
selection and preview settings. Notifications are triggered on the print element's
HTML element and bubble to `document`. In a handler, `event.target` identifies the
originating element, and the second argument contains the settings, when present.

### Events emitted by the print element

| Event | Payload | When emitted |
|-------|-------------------|--------------|
| `mapbender.print.activateSelection` | Preview settings | After the print selection is activated. |
| `mapbender.print.deactivateSelection` | None | When the print selection is deactivated. This is emitted even if the selection was already inactive. |
| `mapbender.print.settingsChanged` | Preview settings | When the selection frame is reset (including activation, scale, rotation input, template or projection changes) or when print quality or rotation changes while the selection is active |
| `mapbender.print.templateSizeChanged` | Preview settings | After the template was changed by the user and the tmeplate size was resolved (either by ajax request or from cache) |

### Preview settings

The settings argument emitted by the print element has the following fields:

| Field | Type | Description |
|-------|------|-------------|
| `template` | string | Selected template identifier. |
| `width` | number | Template map width in meters
| `height` | number | Template map height in meters |
| `scale` | number | Print scale denominator (for example, `1000` for 1:1000). |
| `rotation` | number | Print rotation in degrees, as shown in the rotation input |
| `quality` | number | Selected print quality dpi value, parsed as an integer. |

The emitted settings do **not** contain a `center` field.

### Events received by the print element

The print element listens on `document` for these events:

| Event | Settings argument | Behavior |
|-------|-------------------|----------|
| `mapbender.print.requestPreviewSettings` | None | Each print element with an active selection emits `mapbender.print.activateSelection` with its current preview settings. Inactive print elements do not respond. |
| `mapbender.print.settingsChanged` | `{center: [longitude, latitude], rotation: number}` | Updates the active selection's center and rotation from another element. Coordinates must use `EPSG:4326`; rotation is in degrees. |

Incoming `settingsChanged` events are ignored if they originate from the print
element itself, or if its selection is inactive or has no selection feature.
Only `center` and `rotation` are read; template, dimensions, scale and quality
are not updated. The selection is reset without emitting another
`settingsChanged` event, avoiding a feedback loop.

Note that the incoming and outgoing `settingsChanged` payloads differ: an
external element must supply `center`, even though the print element does not
include it in its own notifications.

### Listening for preview settings

Register the listener before requesting the current settings:

```javascript
$(document).on('mapbender.print.activateSelection', function(event, settings) {
    console.log(event.target, settings);
});
$(document).trigger('mapbender.print.requestPreviewSettings');
```

The request does not activate a selection. The same listener also receives
subsequent selection activations; subscribe to `mapbender.print.settingsChanged`,
`mapbender.print.templateSizeChanged` and `mapbender.print.deactivateSelection`
as needed to keep a preview synchronized.

## Coordinates utility events

`Mapbender.Element.MbCoordinatesUtility` emits lifecycle events on the coordinates
utility element. They bubble to `document`.

### Events emitted by the coordinates utility

| Event | Payload | When emitted |
|-------|---------|--------------|
| `mapbender.coordinatesutility.activate` | None | After map-click coordinate selection is activated. |
| `mapbender.coordinatesutility.deactivate` | None | After map-click coordinate selection is deactivated. |

### Events received by the coordinates utility

The coordinates utility listens on `document` for this event:

| Event | Payload | Behavior |
|-------|---------|----------|
| `mapbender.coordinatesutility.onmapclick` | `{x: number, y: number, srs: string}` | Handles the supplied coordinate like a map click. The coordinate is transformed from `srs` to the current map SRS when necessary. |

[Back to element communication](./elements.md#element-to-element-communication)
