import React from 'react'
import './Footer4.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function Footer4 () {
	return (
		<div className='Footer4_Footer4'>
			<div className='Content'>
				<div className='Logo'>
					<div className='logo'>
						<img className='Vector' src = {ImgAsset.Footer4_Vector} />
						<img className='Vector_1' src = {ImgAsset.Footer4_Vector_1} />
						<img className='Vector_2' src = {ImgAsset.Footer4_Vector_2} />
						<img className='Vector_3' src = {ImgAsset.Footer4_Vector_3} />
					</div>
				</div>
				<div className='Links'>
					<span className='LinkOne'>Link One</span>
					<span className='LinkTwo'>Link Two</span>
					<span className='LinkThree'>Link Three</span>
					<span className='LinkFour'>Link Four</span>
					<span className='LinkFive'>Link Five</span>
				</div>
				<div className='SocialLinks'>
					<undefined className='IconFacebook'/>
					<undefined className='IconInstagram'/>
					<undefined className='IconTwitter'/>
					<undefined className='IconLinkedIn'/>
				</div>
			</div>
			<div className='Credits'>
				<div className='Divider'/>
				<div className='Row'>
					<span className='_2021RelumeAllrightreserved'>2021 Relume. All right reserved.</span>
					<div className='FooterLinks'>
						<span className='PrivacyPolicy'>Privacy Policy</span>
						<span className='TermsofService'>Terms of Service</span>
						<span className='CookiesSettings'>Cookies Settings</span>
					</div>
				</div>
			</div>
		</div>
	)
}