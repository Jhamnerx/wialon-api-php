![](Aspose.Words.d9fa548d-ea2c-40a5-96b4-bd8d9b1c3a38.001.png)		update\


update

Saved on 10/19/2025

Table of contents


# <a name="update"></a>update
This method is used for managing your own tokens and tokens of users to whom you have access. The method is not used for authorization. To log in, use **token/login**.

To create, edit or delete the token, use the **token/update** method:

svc=token/update&params={"callMode":<text>,\
`             `"userId":<text>,\
`             `"h":<text>,\
`             `"app":<text>,\
`             `"at":<uint>,\
`             `"dur":<uint>,\
`             `"fl":<uint>,\
`             `"p":<text>,\
`             `"items":[<long>],\
`             `"deleteAll":<bool>|<text>\
`        `}
## <a name="parameters"></a>Parameters
The request can contain the following parameters. The required parameters are marked with an asterisk (\*).

|Name|Description|
| :- | :- |
|callMode\*|Action you want to perform. To create a token, specify **create** in this parameter. To edit a token, pass **update**, and to delete it, pass **delete**.|
|userId|Subuser ID. The parameter is used to manage other user tokens.|
|h \*|Token name. Consists of 72 characters. This parameter must be used in requests for editing and deleting a token.|
|app\*|Application name.|
|at\*|Token activation time, UNIX-time.<br>You can pass 0 in this parameter so that the token is activated immediately after the request is successfully completed.|
|dur\*|Token duration after activation, seconds.<br>Pass 0 in this parameter to set an infinite duration.|
|fl\*|Access flags.|
|p\*|Custom parameters, value must be an object or an array of objects.|
|items|List of item IDs to which the token grants access.|
|deleteAll|Relevant for **callMode:delete**<br>Pass **1** or **true** to delete all the created tokens.|

![](Aspose.Words.d9fa548d-ea2c-40a5-96b4-bd8d9b1c3a38.002.png)

Tokens are deleted automatically after 100 days of inactivity (even with **dur:0**).

Example of an object for the parameter **p**:

"p":"{\"paramA\":\"valueB\"}"

Example of an array of objects for the parameter **p**:

"p":"[{\"paramA\":\"valueB\"},{\"paramB\":\"valueD\"}]"
### <a name="token-flags"></a>Access flags
|Value|Description|
| :- | :- |
|0x100|Online tracking.|
|0x200|View access to most data.|
|0x400|Modification of non-sensitive data.|
|0x800|Modification of sensitive data.|
|0x1000|Modification of critical data, including message deletion.|
|0x2000|Communication with the unit (sending commands).|
|0xFFFFFFFF|Unlimited operation as an authorized user (allows managing user tokens).|

![](Aspose.Words.d9fa548d-ea2c-40a5-96b4-bd8d9b1c3a38.003.png)

For further information about token flags, see [Tokens](https://help.wialon.com/en/api/user-guide/data-format/tokens).
## <a name="response"></a>Response
If the request is completed successfully, a response of the following format is returned:

{\
`    `"h":<text>,       /\* Unique token name, 72 characters. \*/\
`    `"app":<text>,     /\* Application name. \*/\
`    `"at":<uint>,      /\* Token activation time, UNIX-time. \*/\
`    `"ct":<uint>,      /\* Token creation time, UNIX-time. \*/\
`    `"dur":<uint>,     /\* Token duration after activation, seconds. \*/\
`    `"fl":<uint>,      /\* Access flags. \*/\
`    `"items":[<long>], /\* List of item IDs to which the token grants access. \*/\
`    `"p":<text>        /\* Custom parameters. The value must be an object or an array of objects. \*/\
}

If the request fails, an error code is returned.
### <a name="errorcodes"></a>Error codes
|Error code|Description|
| :- | :- |
|4|Wrong input parameters.|
|1003|Request limit reached.|
|7|<p>One of the following errors:</p><p>Wrong token.</p><p>User token not found.</p><p>Failed to delete the token.</p><p>No ADF\_ACL\_USER\_OPERATE\_AS access right to the user.</p>|

1 / 1

