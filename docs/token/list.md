![](Aspose.Words.59d35b75-35e6-45ed-ae8c-e83033f63d6b.001.png)		list\


list

Saved on 10/19/2025

Table of contents


# <a name="list"></a>list
To get the list of tokens, use the token/list method.

svc=token/list&params={"userId":<text>}
## <a name="parameters"></a>Parameters
The request can contain the **userId** parameter, specifying the subuser ID. The parameter is optional.
## <a name="response"></a>Response
If the request is completed successfully, a response of the following format is returned:

[\
`  `{\
`    `"h": <text>,        /\* Unique token name, 72 symbols. \*/\
`    `"app": <text>,      /\* Application name. \*/\
`    `"at": <uint>,       /\* Token activation time, UNIX time. \*/\
`    `"ct": <uint>,       /\* Token creation time, UNIX time. \*/\
`    `"dur": <uint>,      /\* Token duration after activation, in seconds. \*/\
`    `"fl": <uint>,       /\* Access flags. \*/\
`    `"items": [<long>],  /\* List of item IDs to which the token grants access. \*/\
`    `"p": <text>         /\* Custom parameters; the value must be an object or an array of objects. \*/\
`  `},\
... /\* Other tokens (if any). \*/\
]

If the request fails, the response contains error code 7, indicating that the user doesn’t have the required access right (ADF\_ACL\_ITEM\_VIEW\_PROPERTIES).
1 / 1

