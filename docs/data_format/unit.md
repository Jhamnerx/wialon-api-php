![](Aspose.Words.c0f4065a-1590-4cae-a0d7-0c14b3829310.001.png) Units\

Units

Saved on 10/18/2025

Table of contents

# <a name="units"></a>Units

Depending on the specified flags, the response format may vary.

This chapter describes the flags that can be applied to units and the corresponding parts of the resulting JSON they control. If multiple flags are specified, their respective parts are combined into a single JSON.

![](Aspose.Words.c0f4065a-1590-4cae-a0d7-0c14b3829310.002.png) All flags are used only in DEC format.

## <a name="unitflags"></a>Unit flags

The following flags may be applied to units:

| HEX value          | DEC value           | Description                                                                         |
| :----------------- | :------------------ | :---------------------------------------------------------------------------------- |
| 0x00000001         | 1                   | [General properties](#general) (base flag)                                          |
| 0x00000002         | 2                   | [Custom properties](#custom)                                                        |
| 0x00000004         | 4                   | [Billing information](#billing)                                                     |
| 0x00000008         | 8                   | [General custom fields](#custom_fields)                                             |
| 0x00000010         | 16                  | [Image](#image)                                                                     |
| 0x00000020         | 32                  | [Messages](#messages)                                                               |
| 0x00000040         | 64                  | [GUID](#guid)                                                                       |
| 0x00000080         | 128                 | [Administrative custom fields](#admin_fields)                                       |
| 0x00000100         | 256                 | [Advanced properties](#advanced)                                                    |
| 0x00000200         | 512                 | [Commands](#available_commands) available at the moment                             |
| 0x00000400         | 1024                | [Last message and location](#last)                                                  |
| 0x00000800         | 2048                | Driver code                                                                         |
| 0x00001000         | 4096                | [Sensors](#sensors)                                                                 |
| 0x00002000         | 8192                | [Counters](#counters)                                                               |
| 0x00004000         | 16384               | Routes                                                                              |
| 0x00008000         | 32768               | [Maintenance](#maintenance)                                                         |
| 0x00010000         | 65536               | Unit logs                                                                           |
| 0x00020000         | 131072              | Unit configuration in reports: [trip detector and fuel consumption](#trip_detector) |
| 0x00040000         | 262144              | All other unit settings: message validity filtering                                 |
| 0x00080000         | 524288              | List of all possible [commands](#commands) for this unit                            |
| 0x00100000         | 1048576             | [Message parameters](#message)                                                      |
| 0x00200000         | 2097152             | [Unit connection state](#connection)                                                |
| 0x00400000         | 4194304             | [Location](#location)                                                               |
| 0x00800000         | 8388608             | [Profile properties](#profile)                                                      |
| 0x01000000         | 16777216            | [Tasks](#tasks)                                                                     |
| 0x3FFFFFFFFFFFFFFF | 4611686018427387903 | Set all possible unit flags                                                         |

## <a name="general"></a>General properties

The flag of general properties is 0x00000001.

{\
`    `"mu": <uint>, /\* Measurement system:\
`        `0 — SI,\
`        `1 — US,\
`        `2 — imperial,\
`        `3 — metric with gallons \*/\
`    `"nm": "<text>", /\* Name \*/\
`    `"cls": <uint>, /\* Superclass ID: "avl_unit" \*/\
`    `"id": <uint>, /\* Unit ID \*/\
`    `"uacl": <uint> /\* User's access rights to this unit \*/\
}

## <a name="custom"></a>Custom properties

The flag of custom properties is 0x00000002.

{\
`    `"prp": { /\* Custom properties \*/\
`        `"img_rot": "<text>", /\* Rotate images: 1 - yes, 0 - no \*/\
`        `"monitoring_sensor_id": "<text>", /\* Sensor ID which will be displayed in the monitoring system \*/\
`        `"motion_state_sensor_id": "<text>", /\* ID of the sensor used as a motion state source \*/\
`        `"sensors_colors_id": "<text>", /\* ID of the sensor used as a track color source \*/\
`        `"use_sensor_color": "<text>", /\* Use sensor color in the monitoring system: 1 - yes, 0 - no \*/\
\
`        `/\* One of the parameters for selecting the track color source is used \*/\
`         `"sensors_colors": "<text>", /\* Table of colors for tracks colored based on sensor values \*/\
`        `"solid_colors": "<text>", /\* Solid track color \*/\
`        `"speed_colors": "<text>", /\* Table of colors for coloring tracks based on speed \*/\
\
`        `/\* Storage of last used colors \*/\
`        `"track_sensor": "<text>", /\* Table of colors for tracks colored based on sensor values \*/\
`        `"track_solid": "<text>", /\* Solid track color \*/\
`        `"track_speed": "<text>", /\* Table of colors for coloring tracks based on speed \*/\
\
`        `"monitoring_battery_id": "<text>" /\* ID of the sensor showing battery status \*/\
`    `},\
`    `"ct": <uint> /\* Creation time \*/\
}

## <a name="billing"></a>Billing information

The flag of billing information is 0x00000004.

{\
`    `"crt": <uint>, /\* Creator ID \*/\
`    `"bact": <uint> /\* Account ID \*/\
}

## <a name="custom_fields"></a>Custom fields

The flag of custom fields is 0x00000008.

{\
`    `"flds": { /\* Custom fields \*/ \
`        `<text>: { /\* Sequence number \*/\
`            `"id": <uint>, /\* ID \*/\
`            `"n": <text>, /\* Name \*/\
`            `"v": <text> /\* Value \*/\
`        `},\
...\
`    `},\
`    `"fldsmax":<long>, /\* Maximum number of custom fields (-1 for unlimited) \*/\
}

## <a name="image"></a>Unit image

The flag of the unit image is 0x00000010.

{\
`    `"uri": <text> /\* Image link \*/\
`    `"ugi": <uint> /\* Number of image changes \*/\
}

## <a name="messages"></a>Messages

The flag of messages is 0x00000020.

After specifying this flag, you can receive messages from the unit.

## <a name="guid"></a>GUID

The flag of GUID is 0x00000040.

{\
`    `"gd":<text> /\* Unit GUID \*/\
}

## <a name="admin_fields"></a>Administrative fields

The flag of administrative fields is 0x00000080.

{\
`    `"aflds": { /\* Administrative fields \*/ \
`        `"<text>": { /\* Sequence number \*/\
`            `"id": <uint>, /\* ID \*/\
`            `"n": "<text>", /\* Name \*/\
`            `"v": "<text>" /\* Value \*/\
`        `}\
`    `},\
`    `"afldsmax": <long> /\* Maximum number of administrative fields (-1 for unlimited) \*/\
}

## <a name="advanced"></a>Advanced properties

The flag of advanced properties is 0x00000100.

{\
`    `"uid": <text>, /\* Unique ID (hardware) \*/\
`    `"uid2": <text>, /\* Second unique ID (hardware) \*/\
`    `"hw": <long>, /\* Hardware type \*/\
`    `"ph": <text>, /\* Phone number \*/\
`    `"ph2": <text>, /\* Second phone number \*/\
`    `"psw": <text> /\* Password \*/\
}

## <a name="available_commands"></a>Available commands

The flag of available commands is 0x00000200.

{\
`    `"cmds": [ /\* Array of commands \*/\
` `{ \
` `"n": <text>, /\* Name \*/\
` `"a": <uint>, /\* Access level (access rights the user must have to execute this command) \*/\
` `"t": <text>, /\* Link type \*/\
` `"c": <text> /\* Command type \*/\
` `}\
` `]\
}

The types of commands and links are described on the [unit/update_command_definition](https://help.wialon.com/en/api/user-guide/api-reference/unit/update_command_definition) page. The list of access flags for units is provided in the **General** and **Units and unit groups** sections on the [core/check_items_billing](https://help.wialon.com/en/api/user-guide/api-reference/core/check_items_billing) page.

## <a name="last"></a>Last message and location

The flag of the last message and location is 0x00000400.

{\
`    `"pos": { /\* Last known location \*/\
`        `"t": <uint>, /\* Time (UTC) \*/\
`        `"y": <double>, /\* Latitude \*/\
`        `"x": <double>, /\* Longitude \*/\
`        `"z": <double>, /\* Altitude \*/\
`        `"s": <int>, /\* Speed \*/\
`        `"c": <int>, /\* Course \*/\
`        `"sc": <int> /\* Number of satellites \*/\
`    `},\
`    `"lmsg": { /\* Last known message \*/\
...\
`    `}\
}

The message format depends on the message type. All types are described on the [messages](https://help.wialon.com/en/api/user-guide/data-format/messages) page.

## <a name="sensors"></a>Sensors

The flag of sensors is 0x00001000.

{\
`    `"sens": { /\* Sensors \*/\
`        `<text>: { /\* Sequence number of the sensor \*/\
`            `"id": <long>, /\* ID \*/\
`            `"n": <text>, /\* Name \*/\
`            `"t": <text>, /\* Type \*/\
`            `"d": <text>, /\* Description \*/\
`            `"m": <text>, /\* Unit of measurement \*/\
`            `"p": <text>, /\* Parameter \*/\
`            `"f": <uint>, /\* Sensor flags \*/\
`            `"c": <text>, /\* Configuration \*/\
`            `"vt": <uint>, /\* Validation type \*/\
`            `"vs": <uint>, /\* Validation sensor ID \*/\
`            `"tbl": [ /\* Calculation table \*/\
` `{ /\* Parameters \*/\
` `"x": <double>,\
` `"a": <double>,\
` `"b": <double>\
` `}\
` `]\
`        `},\
...\
`    `},\
`    `"sens_max": <long> /\* Maximum number of sensors (-1 for unlimited) \*/\
}

Sensor flags, types of sensors and validation, as well as examples of configuration are provided on the [unit/update_sensor](https://help.wialon.com/en/api/user-guide/api-reference/unit/update_sensor) page.

## <a name="counters"></a>Counters

The flag of counters is 0x00002000.

{\
`    `"cfl": <uint>, /\* Calculation flags \*/\
`    `"cnm": <uint>, /\* Mileage counter, km or miles \*/\
`    `"cneh": <uint>, /\* Engine hours counter, h \*/\
`    `"cnkb": <uint> /\* GPRS traffic counter, KB \*/\
}

Calculation flags are described on the [unit/update_calc_flags](https://help.wialon.com/en/api/user-guide/api-reference/unit/update_calc_flags) page.

## <a name="maintenance"></a>Maintenance

The flag of service intervals is 0x00008000.

{\
`    `"si": { /\* service intervals \*/\
`        `<text>: { /\* sequence number of service interval \*/\
`            `"id": <uint>, /\* ID \*/\
`            `"n": <text>, /\* name \*/\
`            `"t": <text>, /\* description \*/\
`            `"im": <uint>, /\* mileage interval \*/\
`            `"it": <uint>, /\* days interval \*/\
`            `"ie": <uint>, /\* engine hours interval \*/\
`            `"pm": <uint>, /\* last service for mileage interval, km \*/\
`            `"pt": <uint>, /\* last service for days interval, sec (UTC) \*/\
`            `"pe": <uint>, /\* last service for engine hours interval, h \*/\
`            `"c": <uint> /\* done times \*/\
`        `},\
...\
`    `},\
`    `"simax": <long> /\* Maximum number of service intervals (-1 for unlimited) \*/\
}

## <a name="trip_detector"></a>Trip detector and fuel consumption

The flag of the trip detector and fuel consumption is 0x00020000.

{\
`    `"rtd": { /\* Trip detector \*/\
`        `"type": <uint>, /\* Type of movement detection \*/\
`        `"gpsCorrection": <int>, /\* Allow GPS correction: 0 - no, 1 - yes \*/\
`        `"minSat": <uint>, /\* Minimun number of satellites \*/\
`        `"minMovingSpeed": <uint>, /\* Minimum moving speed, km/h \*/\
`        `"minStayTime": <uint>, /\* Minimum parking time, seconds \*/\
`        `"maxMessagesDistance": <uint>, /\* Maximum distance between messages, meters \*/\
`        `"minTripTime": <uint>, /\* Minimum trip time, seconds \*/\
`        `"minTripDistance": <uint> /\* Minimum trip distance, meters \*/\
`    `},\
`    `"rfc": { /\* Fuel consumption \*/\
`        `"calcTypes": <uint>, /\* Type of calculation \*/\
`        `"fuelLevelParams": { /\* Detection of fuel fillings and thefts \*/\
`            `"flags": <uint>, /\* Flags of fillings and thefts \*/\
`            `"ignoreStayTimeout": <uint>, /\* Ignore messages after the start of motion, s \*/\
`            `"minFillingVolume": <uint>, /\* Minimum fuel filling volume, liters \*/\
`            `"minTheftTimeout": <uint>, /\* Minimum stay timeout to detect fuel theft, s \*/\
`            `"minTheftVolume": <uint>, /\* Minimum fuel theft volume, liters \*/\
`            `"filterQuality": <ubyte>, /\* Filtering level (0..255) \*/\
`            `"fillingsJoinInterval": <uint>, /\* Timeout to separate consecutive fillings, s \*/\
`            `"theftsJoinInterval": <uint>, /\* Timeout to separate consecutive thefts, s \*/\
`            `"extraFillingTimeout": <uint> /\* Timeout to detect final filling volume, s \*/\
`        `},\
`        `"fuelConsMath": { /\* Consumption math \*/\
`            `"idling": <double>, /\* Idling, liters per hour \*/\
`            `"urban": <double>, /\* Urban cycle, liters per 100 km \*/\
`            `"suburban": <double> /\* Suburban cycle, liters per 100 km \*/\
`        `},\
`        `"fuelConsRates": { /\* Consumption by rates \*/\
`            `"consSummer": <int>, /\* Summer consumption, liters per 100 km \*/\
`            `"consWinter": <int>, /\* Winter consumption, liters per 100 km \*/\
`            `"winterMonthFrom": <int>, /\* Winter from (month: 0-11) \*/\
`            `"winterDayFrom": <int>, /\* Winter from (day 1-31) \*/\
`            `"winterMonthTo": <int>, /\* Winter to (month 0-11) \*/\
`            `"winterDayTo": <int> /\* Winter to (day 1-31) \*/\
`        `},\
`        `"fuelConsImpulse": { /\* Impulse fuel consumption sensors \*/\
`            `"maxImpulses": <int>, /\* Maximum number of impulses \*/\
`            `"skipZero": <int> /\* Skip the first zero value \*/\
`        `}\
`    `}\
}

Types of movement detection are described on the [unit/get_trip_detector](https://help.wialon.com/en/api/user-guide/api-reference/unit/get_trip_detector) page. Types of fuel consumption calculation as well as filling and theft flags are described on the [get_fuel_settings](https://help.wialon.com/en/api/user-guide/api-reference/unit/get_fuel_settings) page.

## <a name="commands"></a>Commands

The flag of commands is 0x00080000.

{\
`    `"cml": { /\* List of commands \*/\
`        `<text>: { /\* Sequence number of the command \*/\
`            `"id": <uint>, /\* ID \*/\
`            `"n": <text>, /\* Name \*/\
`            `"c": <text>, /\* Type \*/\
`            `"l": <text>, /\* Link type \*/\
`            `"p": <text>, /\* Parameters \*/\
`            `"a": <uint>, /\* Access level (access rights the user must have to send this command) \*/\
`            `"f": <uint> /\* Phone number flags: 0 - any (primary, then secondary), 0x1 - primary, 0x2 - secondary \*/\
`        `},\
...\
`    `},\
`    `"cml_max": <long> /\* Maximum number of commands (-1 for unlimited) \*/\
}

The types of commands and links are described on the [unit/update_command_definition](https://help.wialon.com/en/api/user-guide/api-reference/unit/update_command_definition) page. The list of access flags for units is provided in the **General** and **Units and unit groups** sections on the [check_items_billing](https://help.wialon.com/ru/api/user-guide/api-reference/core/check_items_billing) page.

## <a name="message"></a>Message parameters

Allows using the accumulative system of message parameter values. Parameters will be stored in the corresponding JSON object section, which will store not only the values of parameters from the last message, but also the values of parameters from earlier messages.

The flag of message parameters is 0x00100000.

{\
`    `"prms": { /\* List of message parameters \*/\
`        `<text>: { /\* Parameter name \*/\
`            `"v": <any>, /\* Parameter value \*/\
`            `"ct": <uint>, /\* Time of the last value change \*/\
`            `"at": <uint> /\* Time of the last message with this parameter \*/\
`        `},\
...\
`    `}\
}

## <a name="connection"></a>Connection

The flag of the unit connection state is 0x00200000.

{\
`    `"item": {\
`        `"netconn": <bool>\
`    `}\
}

## <a name="location"></a>Location

The flag of the unit location is 0x00400000.

{\
`    `"pos":{ /\* Last known location \*/\
`        `"t":<uint>, /\* Time (UTC) \*/\
`        `"y":<double>, /\* Latitude \*/\
`        `"x":<double>, /\* Longitude \*/\
`        `"z":<double>, /\* Altitude \*/\
`        `"s":<int>, /\* Speed \*/\
`        `"c":<int>, /\* Course \*/\
`        `"sc":<int> /\* Number of satellites \*/\
`    `}\
}

## <a name="profile"></a>Profile properties

The flag of profile properties is 0x00800000.

{\
`    `"pflds":{\
`        `"<long>":{ /\* Field ID \*/\
`            `"id":<long>, /\* Field ID \*/\
`            `"n":<text>, /\* Field name \*/\
`            `"v":<text> /\* Field value \*/\
`    `}\
}

## <a name="tasks"></a>Tasks

The flag of tasks is 0x01000000.

{\
`    `"task_sub_type": <uint>, /\* Task subtype \*/\
`    `"task_reg_type": <uint>, /\* Register type \*/\
`    `"task_evt_name": <text>, /\* Task name \*/\
`    `"task_id": <text>, /\* Task ID \*/\
`    `"task_update_time": <int>, /\* Last update time \*/\
`    `"task_status": <uint>, /\* Task status \*/\
`    `"task_priority": <uint>, /\* Task priority \*/\
`    `"task_assignee": <long>, /\* Task assignee \*/\
`    `"task_comments": <text>, /\* Comments on the task \*/\
`    `"task_account": <long>, /\* Account of the task \*/\
}
1 / 1
