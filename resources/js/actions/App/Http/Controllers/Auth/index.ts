import LoginController from './LoginController'
import RegisterController from './RegisterController'
import ForgotPasswordController from './ForgotPasswordController'
import ResetPasswordController from './ResetPasswordController'
import ConfirmPasswordController from './ConfirmPasswordController'
import VerificationController from './VerificationController'
import TwoFactorChallengeController from './TwoFactorChallengeController'
const Auth = {
    LoginController: Object.assign(LoginController, LoginController),
RegisterController: Object.assign(RegisterController, RegisterController),
ForgotPasswordController: Object.assign(ForgotPasswordController, ForgotPasswordController),
ResetPasswordController: Object.assign(ResetPasswordController, ResetPasswordController),
ConfirmPasswordController: Object.assign(ConfirmPasswordController, ConfirmPasswordController),
VerificationController: Object.assign(VerificationController, VerificationController),
TwoFactorChallengeController: Object.assign(TwoFactorChallengeController, TwoFactorChallengeController),
}

export default Auth