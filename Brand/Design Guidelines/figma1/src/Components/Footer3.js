import React from 'react'
import './Footer3.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function Footer3 () {
	return (
		<div className='Footer3_Footer3'>
			<div className='Content'>
				<div className='Column'>
					<div className='logo'>
						<img className='Vector' src = {ImgAsset.Footer3_Vector} />
						<img className='Vector_1' src = {ImgAsset.Footer3_Vector_1} />
						<img className='Vector_2' src = {ImgAsset.Footer3_Vector_2} />
						<img className='Vector_3' src = {ImgAsset.Footer3_Vector_3} />
					</div>
					<div className='Content_1'>
						<div className='Content_2'>
							<span className='Address'>Address:</span>
							<span className='Level112SampleStSydneyNSW2000'>Level 1, 12 Sample St, Sydney NSW 2000</span>
						</div>
						<div className='Content_3'>
							<span className='Contact'>Contact:</span>
							<span className='_18001234567inforelumeio'>1800 123 4567<br/>info@relume.io</span>
						</div>
						<div className='SocialLinks'>
							<undefined className='IconFacebook'/>
							<undefined className='IconInstagram'/>
							<undefined className='IconTwitter'/>
							<undefined className='IconLinkedIn'/>
						</div>
					</div>
				</div>
				<div className='Column_1'>
					<div className='LinkList'>
						<span className='LinkOne'>Link One</span>
						<span className='LinkTwo'>Link Two</span>
						<span className='LinkThree'>Link Three</span>
						<span className='LinkFour'>Link Four</span>
						<span className='LinkFive'>Link Five</span>
					</div>
					<div className='LinkList_1'>
						<span className='LinkSix'>Link Six</span>
						<span className='LinkSeven'>Link Seven</span>
						<span className='LinkEight'>Link Eight</span>
						<span className='LinkNine'>Link Nine</span>
						<span className='LinkTen'>Link Ten</span>
					</div>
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