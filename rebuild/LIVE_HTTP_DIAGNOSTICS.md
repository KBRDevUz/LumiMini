# Live HTTP diagnostics

The live inference smoke probe reports a bounded PHP stream transport error when no response body is received. It includes an HTTP status when available and sanitizes endpoint URLs. It never prints request headers or bearer tokens.

Use the resulting error to distinguish DNS resolution, TLS verification, timeout, and connection failures before changing API authentication or inference code.
